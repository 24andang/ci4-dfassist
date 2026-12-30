<?php

namespace App\Controllers\HR;

use App\Controllers\BaseController;
use App\Models\DepartemenModel;
use App\Models\HR\OvertimeEmployeeModel;
use App\Models\HR\OvertimeModel;
use App\Models\Login\UserModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class OvertimeController extends BaseController
{
    public function create()
    {
        $employee = new UserModel();
        $data['employees'] = $employee->where('departemen', session()->get('departemen'))
            ->orderBy('nama', 'ASC')
            ->findAll();

        return view('hr/overtime_create', $data);
    }

    public function getEmployeeByOvertimeDate()
    {
        $tanggal = $this->request->getGet('date');

        if (!$tanggal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tanggal lembur tidak ditemukan.',
                'data' => []
            ]);
        }

        $overtimeModel = new OvertimeModel();

        $niks = $overtimeModel->getEmployeeNikByDate($tanggal);

        return $this->response->setJSON([
            'success' => true,
            'data' => $niks ?? []
        ]);
    }

    // public function getEmployeeByOvertimeDate()
    // {
    //     return $this->response->setJSON([
    //         'success' => true,
    //         'data' => []
    //     ]);
    // }

    public function submit()
    {
        $overtimeModel = new OvertimeModel();
        $overtimeEmployeeModel = new OvertimeEmployeeModel();
        $tanggalLembur = $this->request->getPost('date');
        $getToken = $overtimeModel->makeToken($tanggalLembur);

        if ($overtimeModel->where('token', $getToken)->first()) {
            $getToken = $overtimeModel->makeToken();
        }

        $overtimeData = [
            'token' => $getToken,
            'departement' => session()->get('departemen'),
            'date' => $this->request->getPost('date'),
            'shift' => $this->request->getPost('shift'),
            'hari_libur' => $this->request->getPost('is_holiday'),
            'uang_makan' => $this->request->getPost('meal_allowance'),
            'start_time' => $this->request->getPost('start-time'),
            'end_time' => $this->request->getPost('end-time'),
            'reason' => $this->request->getPost('reason'),
            'created_by' => session()->get('inisial'),
        ];

        $overtimeEmployeeData = [];

        $initials = $this->request->getPost('initial');
        $names = $this->request->getPost('name');
        $nik = $this->request->getPost('nik');

        // Ambil NIK yang sudah ikut lembur pada tanggal yang sama
        $existingNiks = $overtimeModel->getEmployeeNikByDate($tanggalLembur);

        // Pastikan selalu berupa array
        $existingNiks = $existingNiks ?? [];

        // Filter karyawan yang sudah lembur sementara dimatikan
        $existingNiks = [];

        if ($initials && $names && $nik) {
            foreach ($initials as $index => $initial) {

                // Jika NIK sudah pernah lembur pada tanggal tersebut, jangan masukkan lagi
                if (in_array($nik[$index], $existingNiks)) {
                    continue;
                }

                $overtimeEmployeeData[] = [
                    'token' => $getToken,
                    'departement' => session()->get('departemen'),
                    'initial' => $initial,
                    'name' => $names[$index],
                    'nik' => $nik[$index],
                    'employee_approval' => 0,
                    'employee_reason' => ''
                ];
            }
        }

        $overtimeModel->insert($overtimeData);
        $overtimeEmployeeModel->insertBatch($overtimeEmployeeData);

        return redirect()->back()->with('order', 'Berhasil membuat order overtime ' . $getToken);
    }

    public function view()
    {
        $overtimeModel = new OvertimeModel();
        $departemenModel = new DepartemenModel();

        $tanggalAwal = $this->request->getGet('tanggal_awal');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir');
        $selectedDepartemen = $this->request->getGet('departemen');

        $canViewAllDept = in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL']) || session()->get('level') == 4;

        $query = $overtimeModel->where('canceled_by', null);

        if ($canViewAllDept) {
            if (!empty($selectedDepartemen)) {
                $query->where('departement', $selectedDepartemen);
            }

            $data['departemen'] = $departemenModel
                ->select('departemen')
                ->orderBy('departemen', 'ASC')
                ->findAll();
        } else {
            $userDepartemen = session()->get('departemen');
            $query->where('departement', $userDepartemen);
            $selectedDepartemen = $userDepartemen;
            $data['departemen'] = $userDepartemen ? [['departemen' => $userDepartemen]] : [];
        }

        if (!empty($tanggalAwal)) {
            $query->where('date >=', $tanggalAwal);
        }

        if (!empty($tanggalAkhir)) {
            $query->where('date <=', $tanggalAkhir);
        }

        $data['overtimes'] = $query
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data['tanggal_awal'] = $tanggalAwal;
        $data['tanggal_akhir'] = $tanggalAkhir;
        $data['selected_departemen'] = $selectedDepartemen;
        $data['can_view_all_dept'] = $canViewAllDept;

        return view('hr/overtime_view', $data);
    }

    public function viewCancel($token)
    {
        $overtimeModel = new OvertimeModel();

        $overtimeModel
            ->where('token', $token)
            ->set([
                'canceled_by' => session()->get('inisial'),
                'canceled_reason' => $this->request->getPost('canceled_reason'),
                'canceled_at' => date('Y-m-d', time())
            ])
            ->update();

        return redirect()->to('/overtime/view')->with('view', 'Anda membatalkan order overtime ' . $token);
    }

    public function acknowledgeHead($token)
    {
        $overtimeModel = new OvertimeModel();

        $overtimeModel
            ->where('token', $token)
            ->set(['head_acknowledge' => $this->request->getPost('head_acknowledge')])
            ->update();

        return redirect()->to('/overtime/view')->with('view', 'Overtime ' . $token . ' acknowledge by dephead.');
    }

    public function acknowledgeHr($token)
    {
        $overtimeModel = new OvertimeModel();

        $overtimeModel
            ->where('token', $token)
            ->set(['hr_acknowledge' => $this->request->getPost('hr_acknowledge')])
            ->update();

        return redirect()->to('/overtime/view')->with('view', 'Overtime ' . $token . ' acknowledge HR by ' . session()->get('inisial'));
    }

    public function acknowledgePm($token)
    {
        $overtimeModel = new OvertimeModel();

        $overtimeModel
            ->where('token', $token)
            ->set(['pm_acknowledge' => $this->request->getPost('pm_acknowledge')])
            ->update();

        return redirect()->to('/overtime/view')->with('view', 'Overtime ' . $token . ' Approval 3 by ' . session()->get('inisial'));
    }

    public function bulkAcknowledge()
    {
        $overtimeModel = new OvertimeModel();

        $headTokens = $this->request->getPost('head_tokens') ?? [];
        $hrTokens   = $this->request->getPost('hr_tokens') ?? [];
        $pmTokens   = $this->request->getPost('pm_tokens') ?? [];

        $inisial = session()->get('inisial');
        $level = session()->get('level');
        $departemen = session()->get('departemen');

        $total = 0;

        /*
     * =========================
     * APPROVAL HEAD
     * =========================
     */
        if (!empty($headTokens)) {

            $canApproveHead =
                (
                    $level > 2 &&
                    $level < 4
                )
                ||
                (
                    (
                        $departemen == 'HR & GA' ||
                        $departemen == 'HR & GA Plant 2'
                    )
                    &&
                    in_array($inisial, ['IAI', 'AWK', 'DKA', 'ODP'])
                );

            if ($canApproveHead) {

                $overtimeModel
                    ->whereIn('token', $headTokens)
                    ->where('head_acknowledge', null)
                    ->set([
                        'head_acknowledge' => 1
                    ])
                    ->update();

                $total += count($headTokens);
            }
        }

        /*
     * =========================
     * APPROVAL PM
     * =========================
     */
        if (!empty($pmTokens)) {

            $canApprovePm = ($departemen == 'Directorate');

            if ($canApprovePm) {

                $overtimeModel
                    ->whereIn('token', $pmTokens)
                    ->where('head_acknowledge', 1)
                    ->where('pm_acknowledge', null)
                    ->set([
                        'pm_acknowledge' => $inisial
                    ])
                    ->update();

                $total += count($pmTokens);
            }
        }

        /*
     * =========================
     * APPROVAL HR EDIT
     * =========================
     */
        if (!empty($pmTokens)) {

            $canApprovePm = in_array(
                $inisial,
                ['IAI', 'AWK', 'DKA', 'ODP', 'OAL', 'HKO']
            );

            if ($canApprovePm) {

                $overtimeModel
                    ->whereIn('token', $pmTokens)
                    ->where('edited_at !=', null)
                    ->where('hr_acknowledge', null)
                    ->set([
                        'hr_acknowledge' => $inisial
                    ])
                    ->update();

                $total += count($pmTokens);
            }
        }

        if ($total == 0) {
            return redirect()->to('/overtime/view')
                ->with('error', 'Tidak ada overtime yang di-approve.');
        }

        return redirect()->to('/overtime/view')
            ->with('view', $total . ' overtime berhasil di-approve.');
    }

    public function generatePdf($token)
    {
        $overtimeModel = new OvertimeModel();
        $overtimeEmployeeModel = new OvertimeEmployeeModel();

        $data['overtime'] = $overtimeModel->where('token', $token)->first();
        $data['employees'] = $overtimeEmployeeModel
            ->where('token', $token)
            ->where('created_by', null)
            ->findAll();

        // Load view ke dalam string
        $html = view('pdf/overtime_report', $data);

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Kirim output ke browser
        $dompdf->stream('overtime_report.pdf', ['Attachment' => 0]);
    }

    public function report()
    {
        $overtimeModel = new OvertimeModel();
        $overtimeEmployeeModel = new OvertimeEmployeeModel();
        $data['token'] = $this->request->getPost('token-input');

        $data['overtimes'] = $overtimeModel
            ->where('departement', session()->get('departemen'))
            ->where('canceled_at', null)
            ->where('hr_acknowledge !=', null)
            ->findAll();

        $data['employees'] = [];
        if ($data['token']) {
            $data['employees'] = $overtimeEmployeeModel
                ->where('departement', session()->get('departemen'))
                ->where('token', $data['token'])
                ->where('hr_approval =', null)
                ->findAll();
        }
        return view('hr/overtime_report', $data);
    }

    public function reportSubmit()
    {
        $overtimeEmployeeModel = new OvertimeEmployeeModel();
        $initials = $this->request->getPost('initial');
        $token = $this->request->getPost('token');
        $reasons = $this->request->getPost('reason');
        $selects = $this->request->getPost('select'); // hanya checkbox yang dicentang

        if (!empty($selects)) {
            foreach ($selects as $index => $selected) {
                $initial = $initials[$index];
                $reason = $reasons[$index];

                $overtimeEmployeeModel
                    ->where('token', $token)
                    ->where('initial', $initial)
                    ->set([
                        'reason' => $reason,
                        'reported_at' => date("Y-m-d H:i:s"),
                        'created_by' => session()->get('inisial')
                    ])
                    ->update();
            }
        }

        return redirect()->back()->with('success', 'Berita acara berhasil tersubmit');
    }

    public function overtime_history()
    {
        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');
        $overtimeModel = new OvertimeModel();

        $query = $overtimeModel
            ->select('
            overtime.token,
            overtime.departement,
            overtime.date,
            overtime.shift,
            overtime.start_time,
            overtime.end_time,
            overtime.hari_libur,
            overtime.uang_makan,
            overtime.reason,
            overtime.hr_acknowledge,
            overtime.head_acknowledge
')
            ->join(
                'overtime_employee',
                'overtime_employee.token = overtime.token'
            )
            ->where(
                'overtime_employee.nik',
                session()->get('nik')
            );
        if (!empty($tanggal_awal)) {

            $query->where('overtime.date >=', $tanggal_awal);
        }

        if (!empty($tanggal_akhir)) {

            $query->where('overtime.date <=', $tanggal_akhir);
        }

        $data['overtime'] = $query
            ->orderBy('overtime.date', 'DESC')
            ->findAll();

        $data['tanggal_awal']  = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        return view('hr/overtime_history', $data);
    }

    public function edit($id)
    {
        $overtimeModel = new OvertimeModel();
        $overtimeEmployeeModel = new OvertimeEmployeeModel();

        // Ambil data overtime
        $overtime = $overtimeModel->find($id);

        if (!$overtime) {
            return redirect()->back()->with('error', 'Data overtime tidak ditemukan.');
        }

        // Overtime hanya bisa diedit jika Head dan HR sudah approve
        if ($overtime['head_acknowledge'] != 1 || empty($overtime['pm_acknowledge'])) {
            return redirect()->back()->with('error', 'Overtime belum dapat diedit karena belum di-approve Head dan HR.');
        }

        // Ambil karyawan berdasarkan token overtime
        $employees = $overtimeEmployeeModel
            ->where('token', $overtime['token'])
            ->findAll();

        $data = [
            'overtime' => $overtime,
            'employees' => $employees,
        ];

        return view('hr/overtime_edit', $data);
    }

    public function editSubmit()
    {
        $overtimeModel = new OvertimeModel();

        $id = $this->request->getPost('id');
        $startTime = $this->request->getPost('start-time');
        $endTime = $this->request->getPost('end-time');

        // Ambil data overtime
        $overtime = $overtimeModel->find($id);

        if (!$overtime) {
            return redirect()->back()->with('error', 'Data overtime tidak ditemukan.');
        }

        // Pastikan Head dan HR sudah approve
        if ($overtime['head_acknowledge'] != 1 || empty($overtime['pm_acknowledge'])) {
            return redirect()->back()->with('error', 'Overtime belum dapat diedit karena belum di-approve Head dan HR.');
        }

        // Validasi jam
        if (empty($startTime) || empty($endTime)) {
            return redirect()->back()->with('error', 'Jam mulai dan jam selesai wajib diisi.');
        }

        // Jam selesai harus lebih besar dari jam mulai
        if ($endTime <= $startTime) {
            return redirect()->back()->with('error', 'Jam selesai harus lebih besar dari jam mulai.');
        }

        // Update overtime
        $overtimeModel->update($id, [
            'start_time' => $startTime,
            'end_time'   => $endTime,
            'edited_at'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/overtime/view')->with(
            'view',
            'Jam overtime ' . $overtime['token'] . ' berhasil diperbarui.'
        );
    }

    // public function info()
    // {
    //     $overtime = new OvertimeModel();
    //     $overtimeEmployee = new OvertimeEmployeeModel();
    //     $overtimeData = $overtime->findAll();

    //     $overtimes = [];
    //     $mergedData = [];

    //     foreach ($overtimeData as $ot) {
    //         $employees = $overtimeEmployee
    //             ->groupStart()
    //             ->where('initial', session()->get('inisial'))
    //             ->where('token', $ot['token'])
    //             ->groupEnd()
    //             ->findAll();

    //         $overtimes = array_merge($overtimes, $employees);
    //     }

    //     foreach ($overtimes as $ot) {
    //         $orders = $overtime
    //             ->groupStart()
    //             ->where('token', $ot['token'])
    //             ->where('canceled_by', null)
    //             ->groupEnd()
    //             ->findAll();

    //         foreach ($orders as $order) {
    //             $mergedData[] = [
    //                 'token' => $ot['token'],
    //                 'created_by' => $order['created_by'],
    //                 'reason' => $order['reason'],
    //                 'date' => $order['date'],
    //                 'start_time' => $order['start_time'],
    //                 'end_time' => $order['end_time'],
    //                 'employee_reason' => $ot['employee_reason'],
    //                 'employee_approval' => $ot['employee_approval'],
    //             ];
    //         }
    //     }

    //     $data['mergedData'] = $mergedData;
    //     return view('hr/overtime_info', $data);
    // }

    // public function infoAccept($token)
    // {
    //     $overtimeEmployeeModel = new OvertimeEmployeeModel();

    //     $overtimeEmployeeModel
    //         ->groupStart()
    //         ->where('token', $token)
    //         ->where('initial', session()->get('inisial'))
    //         ->groupEnd()
    //         ->set(['employee_approval' => 1])
    //         ->update();

    //     return redirect()->back()->with('accept', 'Anda menerima order overtime ' . $token);
    // }

    // public function infoReject($token)
    // {
    //     $overtimeEmployeeModel = new OvertimeEmployeeModel();

    //     $overtimeEmployeeModel
    //         ->groupStart()
    //         ->where('token', $token)
    //         ->where('initial', session()->get('inisial'))
    //         ->groupEnd()
    //         ->set([
    //             'employee_approval' => 9,
    //             'employee_reason' => $this->request->getPost('employee_reason')
    //         ])
    //         ->update();

    //     return redirect()->back()->with('reject', 'Anda menolak order overtime ' . $token);
    // }
}
