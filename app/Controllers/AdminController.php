<?php

namespace App\Controllers;

use App\Models\Login\UserModel;
use App\Models\HR\IzinModel;
use App\Models\HR\SisaCutiModel;
use App\Models\Hr\OvertimeEmployeeModel;
use App\Models\HR\PersonalDataModel;
use App\Models\HR\EmployeeModel;
use App\Models\HR\FamilyCoreModel;
use App\Models\HR\FamilyParentsModel;
use App\Controllers\BaseController;
use App\Models\Users\JabatanModel;
use App\Models\Users\DepartemenModel;


class AdminController extends BaseController
{
    public function index()
    {
        if (!session()->get('inisial')) {
            return redirect()->to('/login');
        } else {
            $model = new UserModel();
            $jabatanModel = new JabatanModel();
            $deptModel = new DepartemenModel();
            $data['user'] = $model->findAll();
            $data['jabatan'] = $jabatanModel->findAll();
            $data['departemen'] = $deptModel->findAll();

            return view('admin/index', $data);
        }
    }

    public function create()
    {
        $userModel = new UserModel();
        $jabatanModel = new JabatanModel();
        $deptModel = new DepartemenModel();

        $data['departemen'] = $deptModel->findAll();
        $inisial = $this->request->getPost('inisial');
        $userRow = $userModel->where('inisial', $inisial)->first();
        $jabatan =  $this->request->getPost('jabatan');
        $tgl_join = $this->request->getPost('tgl_join');

        if ($userRow) {
            session()->setFlashdata('message', 'Inisial sudah digunakan oleh ' . $userRow['nama'] . ' - ' . $userRow['departemen']);
        } else {
            $data = [
                'inisial' => $inisial,
                'nama' => $this->request->getPost('nama'),
                'nik' => $this->request->getPost('nik'),
                'departemen' => $this->request->getVar('departemen'),
                'tgl_join' => date('d-m-Y', strtotime($tgl_join)),
                'jabatan' => $jabatan,
                'level' => $jabatanModel->select('level')->where('jabatan', $jabatan)->first(),
                'pass' => $this->request->getVar('pass'),
            ];
            $userModel->save($data);
        }
        $data['user'] = $userModel->findAll();
        $data['jabatan'] = $jabatanModel->findAll();

        return redirect()->to('/admin');
    }

    public function update($id)
    {
        $userModel = new UserModel();
        $deptModel = new DepartemenModel();
        $jabatanModel = new JabatanModel();
        $sisaCutiModel = new SisaCutiModel();

        // $data['jabatan'] = $jabatanModel->findAll();
        // $data['departemen'] = $deptModel->findAll();
        $userRow = $userModel->where('id', $id)->first();

        $departemenBaru = $this->request->getPost('dept');

        $updatedata = [
            'nik' => $this->request->getPost('nik'),
            'inisial' => $this->request->getPost('inisial'),
            'nama' => $this->request->getPost('nama'),
            'departemen' => $departemenBaru,
            'jabatan' => $this->request->getPost('jabatan'),
            'tgl_join' => $this->request->getPost('tgl_join'),
            'status' => $this->request->getPost('status'),
            'pass' => $this->request->getVar('pass'),
        ];
        $userModel->update($id, $updatedata);

        // Update departemen pada tabel tb_sisa_cuti berdasarkan NIK
        $sisaCutiModel
            ->where('nik', $userRow['nik'])
            ->set(['departemen' => $departemenBaru])
            ->update();

        $data['user'] = $userModel->findAll();

        session()->setFlashdata('message', 'Data ' . $userRow['nama'] . ' berhasil diubah.');
        return redirect()->back();
    }

    public function delete($id)
    {
        $userModel = new UserModel();
        $jabatanModel = new JabatanModel();
        $deptModel = new DepartemenModel();

        $userModel->delete($id);
        $data['departemen'] = $deptModel->findAll();
        $data['user'] = $userModel->findAll();
        $data['jabatan'] = $jabatanModel->findAll();

        session()->setFlashdata('message', 'Data user dihapus');
        return redirect()->back();
    }

    public function deleteSelected()
    {
        $userModel = new UserModel();
        $izinModel = new IzinModel();
        $sisaCutiModel = new SisaCutiModel();
        $overtimeEmployeeModel = new OvertimeEmployeeModel();

        $employeeModel = new EmployeeModel();
        $personalDataModel = new PersonalDataModel();
        $familyCoreModel = new FamilyCoreModel();
        $familyParentModel = new FamilyParentsModel();

        $ids = $this->request->getPost('ids');

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Tidak ada user yang dipilih.');
        }

        $users = $userModel->whereIn('id', $ids)->findAll();

        if (empty($users)) {
            return redirect()->back()->with('error', 'Data user tidak ditemukan.');
        }

        $dbHR = $izinModel->db;
        $dbUsers = $userModel->db;

        /*
    |--------------------------------------------------------------------------
    | DATABASE HR
    |--------------------------------------------------------------------------
    */

        $dbHR->transBegin();

        foreach ($users as $user) {

            $nik = $user['nik'];

            // Tabel transaksi
            $izinModel->where('nik', $nik)->delete();
            $sisaCutiModel->where('nik', $nik)->delete();
            $overtimeEmployeeModel->where('nik', $nik)->delete();

            // Tabel induk (anak ikut terhapus karena CASCADE)
            if ($employee = $employeeModel->where('nik', $nik)->first()) {
                $employeeModel->delete($employee['id']);
            }

            if ($personal = $personalDataModel->where('nik', $nik)->first()) {
                $personalDataModel->delete($personal['id']);
            }

            if ($core = $familyCoreModel->where('nik', $nik)->first()) {
                $familyCoreModel->delete($core['id']);
            }

            if ($parent = $familyParentModel->where('nik', $nik)->first()) {
                $familyParentModel->delete($parent['id']);
            }
        }

        if ($dbHR->transStatus() === false) {
            $dbHR->transRollback();

            return redirect()->back()->with('error', 'Gagal menghapus data HR.');
        }

        $dbHR->transCommit();

        /*
    |--------------------------------------------------------------------------
    | DATABASE USERS
    |--------------------------------------------------------------------------
    */

        $dbUsers->transBegin();

        $userModel->whereIn('id', $ids)->delete();

        if ($dbUsers->transStatus() === false) {

            $dbUsers->transRollback();

            return redirect()->back()->with('error', 'Gagal menghapus user.');
        }

        $dbUsers->transCommit();

        return redirect()->back()->with(
            'message',
            count($ids) . ' user berhasil dihapus.'
        );
    }

    public function kontrak()
    {
        if (!session()->get('inisial')) {
            return redirect()->to('/login');
        } else {
            $model = new UserModel();
            $jabatanModel = new JabatanModel();
            $deptModel = new DepartemenModel();

            // Mendapatkan tanggal hari ini
            $today = date('Y-m-d');
            // Mendapatkan tanggal 60 hari ke depan
            $sixtyDaysFromNow = date('Y-m-d', strtotime('+60 days'));

            // Query untuk mendapatkan data dengan status dalam 60 hari ke depan
            $data['user'] = $model
                ->where('status <=', $sixtyDaysFromNow) // Tanggal status <= 60 hari dari sekarang
                ->where('status >=', $today) // Tanggal status >= hari ini
                ->findAll();

            $data['jabatan'] = $jabatanModel->findAll();
            $data['departemen'] = $deptModel->findAll();

            return view('admin/kontrak', $data);
        }
    }
}
