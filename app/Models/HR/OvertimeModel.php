<?php

namespace App\Models\HR;

use CodeIgniter\Model;
use App\Models\HR\OvertimeEmployeeModel;

class OvertimeModel extends Model
{
    protected $DBGroup = 'ci4hr';
    protected $table      = 'overtime';

    protected $allowedFields = ['token', 'departement', 'date', 'shift', 'hari_libur', 'uang_makan', 'start_time', 'end_time', 'reason', 'hr_acknowledge', 'head_acknowledge', 'pm_acknowledge', 'created_by', 'canceled_by', 'canceled_reason', 'canceled_at', 'edited_at'];

    public function overtimeEmployee()
    {
        return $this->hasMany(OvertimeEmployeeModel::class, 'token', 'token');
    }

    public function getEmployeeNikByDate($tanggal)
    {
        return $this->select('overtime_employee.nik')
            ->join('overtime_employee', 'overtime_employee.token = overtime.token')
            ->where('overtime.date', $tanggal)
            ->where('overtime.canceled_at', null)
            ->where('overtime_employee.reason IS NULL', null, false)
            ->findColumn('nik');
    }

    public function makeToken($tanggalLembur)
    {
        $namaDept = session()->get('departemen');
        $departemenModel = new \App\Models\DepartemenModel();
        $dept = $departemenModel->where('departemen', $namaDept)->first();

        if (!$dept) {
            return 'UNKERR';
        }

        $kodeDept = $dept['kode_dept'];
        $tanggalFormatted = date('dmy', strtotime($tanggalLembur));
        $baseToken = $kodeDept . $tanggalFormatted;

        $suffix = '';
        $counter = 0;

        // Panggil model ini di dalam fungsi
        $overtimeModel = new \App\Models\HR\OvertimeModel();

        // Cek apakah token sudah ada, jika ada, tambahkan suffix
        while ($overtimeModel->where('token', $baseToken . $suffix)->first()) {
            $suffix = $this->generateSuffix($counter);
            $counter++;
        }

        return $baseToken . $suffix;
    }

    // Fungsi untuk generate suffix a, b, ..., z, aa, ab, ...
    private function generateSuffix($index)
    {
        $letters = 'abcdefghijklmnopqrstuvwxyz';
        $base = strlen($letters);
        $suffix = '';

        do {
            $suffix = $letters[$index % $base] . $suffix;
            $index = intval($index / $base) - 1;
        } while ($index >= 0);

        return $suffix;
    }

    // public function makeToken($tanggalLembur)
    // {
    //     $namaDept = session()->get('departemen');
    //     $departemenModel = new \App\Models\DepartemenModel();
    //     $dept = $departemenModel->where('departemen', $namaDept)->first();

    //     if (!$dept) {
    //         return 'UNKERR';
    //     }

    //     $kodeDept = $dept['kode_dept'];

    //     // Format tanggal jadi ddmmyy
    //     $tanggalFormatted = date('dmy', strtotime($tanggalLembur));

    //     return $kodeDept . $tanggalFormatted;
    // }

    // public function makeToken()
    // {
    //     $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    //     return substr(str_shuffle($characters), 0, 6);
    // }
}
