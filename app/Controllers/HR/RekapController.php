<?php

namespace App\Controllers\HR;

use App\Models\Login\UserModel;
use App\Models\HR\IzinModel;
use App\Models\Users\DepartemenModel;
use App\Models\HR\SisaCutiModel;
use App\Controllers\BaseController;
use App\Models\HR\OvertimeEmployeeModel;
use App\Models\HR\OvertimeModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;


class RekapController extends BaseController
{
    public function rekap()
    {
        $izinModel = new IzinModel();
        $departemenModel = new DepartemenModel();

        // Mendapatkan semua departemen untuk ditampilkan di filter dropdown
        $data['departemen'] = $departemenModel->findAll();

        // Mengambil nilai filter dari form
        $filterDept = $this->request->getVar('departemen');
        $startDate = $this->request->getVar('start_date');
        $endDate = $this->request->getVar('end_date');

        // Mengambil data rekap sesuai filter yang diberikan
        $data['kehadiran'] = $izinModel->getRekapKehadiran($filterDept, $startDate, $endDate);

        return view('hr/rekap_kehadiran', $data);
    }


    public function excel()
    {

        $input = [[
            'nik' => $this->request->getVar('nik'),
            'nama' => $this->request->getVar('nama'),
            'I' => $this->request->getVar('I'),
            'C' => $this->request->getVar('C'),
            'S' => $this->request->getVar('S'),
            'CL' => $this->request->getVar('CL'),
            'Late' => $this->request->getVar('Late'),
            'PA' => $this->request->getVar('PA'),
            'LK' => $this->request->getVar('LK'),
        ]];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header kolom
        $sheet->setCellValue('A1', 'nik');
        $sheet->setCellValue('B1', 'nama');
        $sheet->setCellValue('C1', 'I');
        $sheet->setCellValue('D1', 'C');
        $sheet->setCellValue('E1', 'S');
        $sheet->setCellValue('F1', 'CL');
        $sheet->setCellValue('G1', 'Late');
        $sheet->setCellValue('H1', 'PA');
        $sheet->setCellValue('I1', 'LK');

        // Isi data ke spreadsheet
        $row = 2; // Mulai dari baris ke-2
        foreach ($input as $record) {
            $sheet->setCellValue('A' . $row, $record['nik']);
            $sheet->setCellValue('B' . $row, $record['nama']);
            $sheet->setCellValue('C' . $row, $record['I']);
            $sheet->setCellValue('D' . $row, $record['C']);
            $sheet->setCellValue('E' . $row, $record['S']);
            $sheet->setCellValue('F' . $row, $record['CL']);
            $sheet->setCellValue('G' . $row, $record['Late']);
            $sheet->setCellValue('H' . $row, $record['PA']);
            $sheet->setCellValue('I' . $row, $record['LK']);
            $row++;
        }

        // Tulis ke file Excel
        $writer = new Xlsx($spreadsheet);
        $filename = 'data_export.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function hari_ini()
    {
        $izinModel = new IzinModel();
        $data['izin_hari_ini'] = $izinModel
            ->where('izin_awal', date('Y-m-d'))
            ->groupStart()
            ->where('alasan_izin', 'pulang lebih awal')
            ->orWhere('alasan_izin', 'meninggalkan kantor')
            ->groupEnd()
            ->findAll();

        $hari = array(
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        );

        $data['hari'] = $hari[date('l')];

        return view('/hr/rekap_hari_ini', $data);
    }

    public function rekap_dept()
    {
        $izinModel = new IzinModel();
        $userModel = new UserModel();
        $data['alasan'] = $this->request->getVar('alasan');
        $inisial = $this->request->getVar('inisial');
        $tgl1 = $this->request->getVar('date1');
        $tgl2 = $this->request->getVar('date2');

        if ($data['alasan'] && !$inisial) {
            $dataIzin = $izinModel
                ->where('departemen', session()->get('departemen'))
                ->where('alasan_izin', $data['alasan'])
                ->where('approval1', 1)
                ->groupStart()
                ->where('izin_awal <=', $tgl2)  // Ambil data yang dimulai sebelum atau pada tanggal akhir filter
                ->where('izin_akhir >=', $tgl1) // Ambil data yang berakhir setelah atau pada tanggal awal filter
                ->orWhere('izin_akhir', null)
                ->orderBy('izin_awal', 'ASC')
                ->groupEnd()
                ->findAll();

            $filteredData = [];
            foreach ($dataIzin as $izin) {
                $izinAkhir = $izin['izin_akhir'] ?: $izin['izin_awal'];

                $startDate = max($izin['izin_awal'], $tgl1); // Ambil tanggal yang lebih besar antara izin_awal dan date1
                $endDate = min($izinAkhir, $tgl2);

                if ($startDate <= $endDate) {
                    $izin['izin_akhir'] = $endDate;
                    $filteredData[] = $izin;
                }
            }

            $data['izin'] = $filteredData;
            $data['users'] = $userModel->where('departemen', session()->get('departemen'))->findAll();
        } elseif ($data['alasan'] && $inisial) {
            $dataIzin = $izinModel
                ->where('departemen', session()->get('departemen'))
                ->where('inisial', $inisial)
                ->where('alasan_izin', $data['alasan'])
                ->where('approval1', 1)
                ->groupStart()
                ->where('izin_awal <=', $tgl2)  // Ambil data yang dimulai sebelum atau pada tanggal akhir filter
                ->where('izin_akhir >=', $tgl1) // Ambil data yang berakhir setelah atau pada tanggal awal filter
                ->orWhere('izin_akhir', null)
                ->orderBy('izin_awal', 'ASC')
                ->groupEnd()
                ->findAll();

            $filteredData = [];
            foreach ($dataIzin as $izin) {
                $izinAkhir = $izin['izin_akhir'] ?: $izin['izin_awal'];

                $startDate = max($izin['izin_awal'], $tgl1); // Ambil tanggal yang lebih besar antara izin_awal dan date1
                $endDate = min($izinAkhir, $tgl2);

                if ($startDate <= $endDate) {
                    $izin['izin_akhir'] = $endDate;
                    $filteredData[] = $izin;
                }
            }

            $data['izin'] = $filteredData;
            $data['users'] = $userModel->where('departemen', session()->get('departemen'))->findAll();
        } else {
            $data['izin'] = [];
            $data['users'] = $userModel->where('departemen', session()->get('departemen'))->findAll();
        }

        return view('hr/rekap_dept', $data);
    }

    public function cut_off()
    {
        $izinModel = new IzinModel();
        $departemenModel = new DepartemenModel();
        $data['alasan'] = $this->request->getVar('alasan');
        $data['devisi'] = $this->request->getVar('dept');
        $data['nama'] = $this->request->getVar('nama');
        $tgl1 = $this->request->getVar('date1');
        $tgl2 = $this->request->getVar('date2');

        if ($data['alasan']) {
            // Ambil data yang berpotensi berada dalam range filter
            $dataIzin = $izinModel
                ->where('departemen', $data['devisi'])
                ->where('alasan_izin', $data['alasan'])
                ->like('nama', $data['nama'])
                ->groupStart()
                ->where('izin_awal <=', $tgl2)  // Ambil data yang dimulai sebelum atau pada tanggal akhir filter
                ->where('izin_akhir >=', $tgl1) // Ambil data yang berakhir setelah atau pada tanggal awal filter
                ->orWhere('izin_akhir', null)
                ->groupEnd()
                ->findAll();

            $filteredData = [];
            foreach ($dataIzin as $izin) {
                $izinAkhir = $izin['izin_akhir'] ?: $izin['izin_awal'];

                $startDate = max($izin['izin_awal'], $tgl1); // Ambil tanggal yang lebih besar antara izin_awal dan date1
                $endDate = min($izinAkhir, $tgl2);

                if ($startDate <= $endDate) {
                    $izin['izin_akhir'] = $endDate;
                    $filteredData[] = $izin;
                }
            }

            $data['izin'] = $filteredData;
            $data['departemen'] = $departemenModel->findAll();
            $data['date'] = [
                'start' => $tgl1,
                'end' => $tgl2
            ];
        } else {
            $data['izin'] = [];
            $data['departemen'] = $departemenModel->findAll();
            $data['date'] = [
                'start' => null,
                'end' => null
            ];
        }

        return view('/hr/rekap_cut_off', $data);
    }

    public function sisa_cuti()
    {
        $usersModel = new UserModel();
        $sisaCutiModel = new SisaCutiModel();

        $selectedDept = $this->request->getGet('departemen');

        // Filter data users berdasarkan departemen
        if ($selectedDept) {
            $users = $usersModel
                ->where('departemen', $selectedDept)
                ->orderBy('nama', 'ASC') // Mengurutkan berdasarkan nama secara ascending (A-Z)
                ->findAll();
        } else {
            $users = $usersModel->orderBy('nama', 'ASC')->findAll();
        }

        // Gabungkan data users dan sisa cuti
        $data['users'] = [];
        foreach ($users as $user) {
            $cutiQuery = $sisaCutiModel->where('nik', $user['nik']);
            $cuti = $cutiQuery->findAll();

            $cutiData = [];
            foreach ($cuti as $row) {
                $cutiData[] = $row['periode'] . ' : ' . $row['sisa_cuti'];
            }

            $data['users'][] = [
                'nik' => $user['nik'],
                'nama' => $user['nama'],
                'tgl_join' => $user['tgl_join'],
                'sisa_cuti' => implode(' | ', $cutiData),
            ];
        }

        // Data untuk dropdown filter
        $data['departemen'] = ['Directorate', 'Engineering', 'Finance & Accounting', 'HR & GA', 'HR & GA Plant-2', 'IT', 'Laboratorium', 'PBF', 'PPIC', 'PPIC Plant-2', 'Production', 'Production Plant-2', 'Purchasing', 'Quality Assurance', 'Quality Control', 'Quality Control Plant-2', 'Quality System', 'RND', 'Supply Chain'];
        $data['selectedDept'] = $selectedDept;

        return view('/HR/rekap_cuti', $data);
    }

    public function lembur()
    {
        $userModel       = new UserModel();
        $employeeModel   = new OvertimeEmployeeModel();
        $overtimeModel   = new OvertimeModel();
        $departemenModel = new DepartemenModel();

        $departemen    = $this->request->getGet('departemen');
        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        /*
    |--------------------------------------------------------------------------
    | DROPDOWN DEPARTEMEN
    |--------------------------------------------------------------------------
    */

        $data['departemen'] = $departemenModel
            ->select('departemen')
            ->orderBy('departemen', 'ASC')
            ->findAll();

        /*
    |--------------------------------------------------------------------------
    | DATA HASIL FILTER
    |--------------------------------------------------------------------------
    */

        $data['employee'] = [];

        if (!empty($departemen) && !empty($tanggal_awal) && !empty($tanggal_akhir)) {

            /*
        |--------------------------------------------------------------------------
        | AMBIL TOKEN DARI TABEL OVERTIME
        |--------------------------------------------------------------------------
        */

            $overtime = $overtimeModel
                ->select('token')
                ->where('departement', $departemen)
                ->where('date >=', $tanggal_awal)
                ->where('date <=', $tanggal_akhir)
                ->where('canceled_at', null)
                ->findAll();


            /*
        |--------------------------------------------------------------------------
        | AMBIL LIST TOKEN
        |--------------------------------------------------------------------------
        */

            $tokenList = array_unique(array_column($overtime, 'token'));

            /*
        |--------------------------------------------------------------------------
        | AMBIL NAMA BERDASARKAN TOKEN
        |--------------------------------------------------------------------------
        */

            if (!empty($tokenList)) {

                $data['employee'] = $employeeModel
                    ->select('DISTINCT(name) as name')
                    ->whereIn('token', $tokenList)
                    ->where('reason', null)
                    ->orderBy('name', 'ASC')
                    ->findAll();
            }
        }

        return view('hr/rekap_lembur', $data);
    }

    public function lembur_dept()
    {
        $userModel       = new UserModel();
        $employeeModel   = new OvertimeEmployeeModel();
        $overtimeModel   = new OvertimeModel();
        $departemenModel = new DepartemenModel();

        $departemen    = $this->request->getGet('departemen');
        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        /*
    |--------------------------------------------------------------------------
    | DROPDOWN DEPARTEMEN
    |--------------------------------------------------------------------------
    */

        $data['departemen'] = $departemenModel
            ->select('departemen')
            ->orderBy('departemen', 'ASC')
            ->findAll();

        /*
    |--------------------------------------------------------------------------
    | DATA HASIL FILTER
    |--------------------------------------------------------------------------
    */

        $data['employee'] = [];

        if (!empty($departemen) && !empty($tanggal_awal) && !empty($tanggal_akhir)) {

            /*
        |--------------------------------------------------------------------------
        | AMBIL TOKEN DARI TABEL OVERTIME
        |--------------------------------------------------------------------------
        */

            $overtime = $overtimeModel
                ->select('token')
                ->where('departement', $departemen)
                ->where('date >=', $tanggal_awal)
                ->where('date <=', $tanggal_akhir)
                ->where('canceled_at', null)
                ->findAll();


            /*
        |--------------------------------------------------------------------------
        | AMBIL LIST TOKEN
        |--------------------------------------------------------------------------
        */

            $tokenList = array_unique(array_column($overtime, 'token'));

            /*
        |--------------------------------------------------------------------------
        | AMBIL NAMA BERDASARKAN TOKEN
        |--------------------------------------------------------------------------
        */

            if (!empty($tokenList)) {

                $data['employee'] = $employeeModel
                    ->select('DISTINCT(name) as name')
                    ->whereIn('token', $tokenList)
                    ->orderBy('name', 'ASC')
                    ->where('reason', null)
                    ->findAll();
            }
        }

        return view('hr/rekap_lembur_dept', $data);
    }

    public function export_lembur()
    {
        $employeeModel = new OvertimeEmployeeModel();
        $overtimeModel = new OvertimeModel();

        $name          = $this->request->getGet('name');
        $departemen    = $this->request->getGet('departemen');
        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $employee = $employeeModel
            ->where('name', $name)
            ->where('reason', null)
            ->first();

        if (!$employee) {

            return redirect()->back()
                ->with('error', 'Data employee tidak ditemukan');
        }

        $tokens = $employeeModel
            ->select('token')
            ->where('name', $name)
            ->where('reason', null)
            ->findAll();

        $tokenList = array_unique(
            array_column($tokens, 'token')
        );

        $overtime = $overtimeModel
            ->whereIn('token', $tokenList)
            ->where('departement', $departemen)
            ->where('date >=', $tanggal_awal)
            ->where('date <=', $tanggal_akhir)
            ->where('canceled_at', null)
            ->orderBy('date', 'ASC')
            ->findAll();

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->mergeCells('B1:J1');

        $sheet->setCellValue(
            'B1',
            'REKAPITULASI JAM LEMBUR'
        );

        $sheet->getStyle('B1')
            ->getFont()
            ->setBold(true)
            ->setSize(14);

        $sheet->getStyle('B1')
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );
        $sheet->setCellValue('B3', 'Nama');
        $sheet->setCellValue('C3', $employee['name']);

        $sheet->setCellValue('B4', 'Inisial');
        $sheet->setCellValue('C4', $employee['initial']);

        $sheet->setCellValue('B5', 'Dept');
        $sheet->setCellValue('C5', $employee['departement']);

        $sheet->getStyle('B3:B5')
            ->getFont()
            ->setBold(true)
            ->setSize(12);

        $sheet->setCellValue(
            'E3',
            'Periode'
        );

        $sheet->getStyle('E3')
            ->getFont()
            ->setBold(true)
            ->setSize(12);

        $sheet->setCellValue(
            'F3',
            $tanggal_awal . ' s/d ' . $tanggal_akhir
        );
        $startTable = 8;

        $startTable = 8;

        /*
|--------------------------------------------------------------------------
| MERGE HEADER
|--------------------------------------------------------------------------
*/

        $sheet->mergeCells('B8:B9');
        $sheet->mergeCells('C8:C8');
        $sheet->mergeCells('D8:D9');
        $sheet->mergeCells('E8:E9');
        $sheet->mergeCells('F8:F9');
        $sheet->mergeCells('G8:G9');
        $sheet->mergeCells('H8:I8');
        $sheet->mergeCells('J8:J9');
        $sheet->mergeCells('K8:K9');

        /*
|--------------------------------------------------------------------------
| HEADER UTAMA
|--------------------------------------------------------------------------
*/

        $sheet->setCellValue('B8', 'Tanggal');

        $sheet->setCellValue('C8', 'Hari Libur');
        $sheet->setCellValue('C9', '(Y/N)');

        $sheet->setCellValue('D8', 'Shift');

        $sheet->setCellValue('E8', 'Jam Mulai');

        $sheet->setCellValue('F8', 'Jam Selesai');

        $sheet->setCellValue('G8', 'Jumlah Lembur dalam Jam');

        $sheet->setCellValue('H8', 'Jumlah Lembur dalam Angka');

        $sheet->setCellValue('H9', 'Format Angka');

        $sheet->setCellValue('I9', 'Format Menit');

        $sheet->setCellValue('J8', 'Approved Jam Lembur');

        $sheet->setCellValue('K8', 'Token');

        $col = 'B';

        $sheet->getStyle('B8:k9')
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('B8:k9')
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        $sheet->getStyle('B8:k9')
            ->getAlignment()
            ->setVertical(
                Alignment::VERTICAL_CENTER
            );

        $sheet->getStyle('B8:k9')
            ->getAlignment()
            ->setWrapText(true);

        $sheet->getStyle('B8:k9')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID);

        $sheet->getStyle('B8:k9')
            ->getFill()
            ->getStartColor()
            ->setRGB('AEAEAE');

        $rowData = 10;

        $totalJam = 0;
        $totalHours = 0;
        $totalMinutes = 0;

        $totalFormatAngka = 0;
        $totalFormatMenit = 0;

        $totalApproved = 0;

        $totalLemburMinutes = 0;
        $totalApprovedMinutes = 0;

        foreach ($overtime as $row) {

            $start = strtotime($row['start_time']);
            $end   = strtotime($row['end_time']);

            $diff = $end - $start;

            // ==================================================
            // HITUNG JAM DAN MENIT LEMBUR
            // ==================================================

            $hours = floor($diff / 3600);

            $minutes = floor(
                ($diff % 3600) / 60
            );


            // Format Jam Lembur
            // Contoh: 05:30

            $jamLembur = sprintf(
                '%02d:%02d',
                $hours,
                $minutes
            );

            // ==================================================
            // TOTAL MENIT LEMBUR DATA INI
            // ==================================================

            $totalMinutesLembur =
                ($hours * 60) + $minutes;

            // ==================================================
            // FORMAT ANGKA DAN FORMAT MENIT
            // ==================================================

            $formatAngka = $hours;

            $formatMenit = $minutes;

            // ==================================================
            // HITUNG APPROVED JAM LEMBUR
            // ==================================================

            if ($totalMinutesLembur > 240) {

                // Lebih dari 4 jam
                // Potong 30 menit istirahat

                $approvedTotalMinutes =
                    $totalMinutesLembur - 30;
            } else {

                $approvedTotalMinutes =
                    $totalMinutesLembur;
            }

            // ==================================================
            // FORMAT APPROVED KE HH:MM
            // ==================================================

            $approvedHours = floor(
                $approvedTotalMinutes / 60
            );

            $approvedMinutes =
                $approvedTotalMinutes % 60;


            $approvedJam = sprintf(
                '%02d:%02d',
                $approvedHours,
                $approvedMinutes
            );

            // ==================================================
            // AKUMULASI TOTAL
            // ==================================================

            $totalLemburMinutes +=
                $totalMinutesLembur;

            $totalApprovedMinutes +=
                $approvedTotalMinutes;

            // approved jam lembur

            $angka = $hours + ($minutes / 60);

            $totalJam += $angka;

            $sheet->setCellValue(
                'B' . $rowData,
                $row['date']
            );

            $hariLibur = '';

            if ($row['hari_libur'] === '1' || $row['hari_libur'] === 1) {

                $hariLibur = 'Y';
            } elseif ($row['hari_libur'] === '0' || $row['hari_libur'] === 0) {

                $hariLibur = 'N';
            }

            $sheet->setCellValue(
                'C' . $rowData,
                $hariLibur
            );

            $sheet->setCellValue(
                'D' . $rowData,
                $row['shift']
            );

            $sheet->setCellValue(
                'E' . $rowData,
                $row['start_time']
            );

            $sheet->setCellValue(
                'F' . $rowData,
                $row['end_time']
            );

            $sheet->setCellValue(
                'G' . $rowData,
                $jamLembur
            );

            // Format Angka
            $sheet->setCellValue(
                'H' . $rowData,
                $formatAngka
            );

            $sheet->getStyle(
                'H' . $rowData
            )->getNumberFormat()->setFormatCode('0.00');


            // Format Menit
            $sheet->setCellValue(
                'I' . $rowData,
                $formatMenit
            );

            $sheet->getStyle(
                'I' . $rowData
            )->getNumberFormat()->setFormatCode('0.00');


            // Approved Jam Lembur
            $sheet->setCellValue(
                'J' . $rowData,
                $approvedJam
            );

            $sheet->setCellValue(
                'K' . $rowData,
                $row['token']
            );

            $rowData++;
        }

        // ==================================================
        // KONVERSI TOTAL JAM LEMBUR
        // ==================================================

        $totalHours = floor(
            $totalLemburMinutes / 60
        );

        $totalMinutesSisa =
            $totalLemburMinutes % 60;


        $totalJamFormatted = sprintf(
            '%02d:%02d',
            $totalHours,
            $totalMinutesSisa
        );


        // ==================================================
        // KONVERSI TOTAL APPROVED
        // ==================================================

        $totalApprovedHours = floor(
            $totalApprovedMinutes / 60
        );

        $totalApprovedMinutesSisa =
            $totalApprovedMinutes % 60;


        $totalApprovedFormatted = sprintf(
            '%02d:%02d',
            $totalApprovedHours,
            $totalApprovedMinutesSisa
        );

        /*
|--------------------------------------------------------------------------
| TOTAL
|--------------------------------------------------------------------------
*/

        $sheet->mergeCells(
            'B' . $rowData . ':F' . $rowData
        );

        $sheet->setCellValue(
            'B' . $rowData,
            'Total'
        );

        // Center tulisan Total
        $sheet->getStyle(
            'B' . $rowData . ':F' . $rowData
        )->getAlignment()->setHorizontal(
            \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
        );

        $sheet->getStyle(
            'B' . $rowData . ':F' . $rowData
        )->getAlignment()->setVertical(
            \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
        );

        // ==================================================
        // TOTAL JAM LEMBUR
        // Contoh: 27:30
        // ==================================================

        $sheet->setCellValue(
            'G' . $rowData,
            $totalJamFormatted
        );

        // ==================================================
        // TOTAL FORMAT ANGKA
        // Contoh: 27.00
        // ==================================================

        $sheet->setCellValue(
            'H' . $rowData,
            $totalHours
        );

        $sheet->getStyle(
            'H' . $rowData
        )->getNumberFormat()->setFormatCode('0.00');

        // ==================================================
        // TOTAL FORMAT MENIT
        // Contoh: 30.00
        // ==================================================

        $sheet->setCellValue(
            'I' . $rowData,
            $totalMinutesSisa
        );

        $sheet->getStyle(
            'I' . $rowData
        )->getNumberFormat()->setFormatCode('0.00');

        // ==================================================
        // TOTAL APPROVED JAM LEMBUR
        // Contoh: 27:00
        // ==================================================

        $sheet->setCellValue(
            'J' . $rowData,
            $totalApprovedFormatted
        );

        $sheet->getStyle(
            'B' . $rowData . ':J' . $rowData
        )->getFont()->setBold(true);

        foreach (range('B', 'K') as $column) {

            $sheet->getColumnDimension($column)
                ->setAutoSize(true);
        }
        $sheet->getStyle(
            'B8:k' . $rowData
        )->getBorders()->getAllBorders()->setBorderStyle(
            Border::BORDER_THIN
        );

        $sheet->getStyle(
            'B10:k' . ($rowData - 1)
        )->getAlignment()->setHorizontal(
            Alignment::HORIZONTAL_CENTER
        );

        // Baris total center
        $sheet->getStyle(
            'G' . $rowData . ':k' . $rowData
        )
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        // Tulisan Total rata kiri
        $sheet->getStyle(
            'B' . $rowData
        )
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        $sheet->getStyle(
            'B10:k' . ($rowData - 1)
        )->getAlignment()->setVertical(
            Alignment::VERTICAL_CENTER
        );

        $filename = 'Rekap_Lembur_' .
            preg_replace('/[^A-Za-z0-9]/', '_', $employee['name']) .
            '.xlsx';

        header(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        header(
            'Content-Disposition: attachment;filename="' . $filename . '"'
        );

        header(
            'Cache-Control: max-age=0'
        );

        $sheet->getStyle('J10:J' . $rowData)
            ->getNumberFormat()
            ->setFormatCode('0.0');

        $writer = new Xlsx($spreadsheet);

        $writer->save('php://output');

        exit;
    }

    public function exportAll()
    {
        $employeeModel = new OvertimeEmployeeModel();
        $overtimeModel = new OvertimeModel();

        $departemen    = $this->request->getGet('departemen');
        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        /*
    |--------------------------------------------------------------------------
    | VALIDASI FILTER
    |--------------------------------------------------------------------------
    */

        if (
            empty($departemen) ||
            empty($tanggal_awal) ||
            empty($tanggal_akhir)
        ) {
            return redirect()->back()->with(
                'error',
                'Silakan pilih Departemen, Tanggal Awal, dan Tanggal Akhir.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | AMBIL TOKEN BERDASARKAN FILTER
    |--------------------------------------------------------------------------
    */

        $overtime = $overtimeModel
            ->select('token')
            ->where('departement', $departemen)
            ->where('date >=', $tanggal_awal)
            ->where('date <=', $tanggal_akhir)
            ->where('canceled_at', null)
            ->findAll();

        $tokenList = array_unique(
            array_column($overtime, 'token')
        );

        if (empty($tokenList)) {
            return redirect()->back()->with(
                'error',
                'Tidak ada data lembur pada filter tersebut.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | AMBIL SEMUA KARYAWAN
    |--------------------------------------------------------------------------
    */

        $employees = $employeeModel
            ->select('name, MAX(nik) as nik, MAX(initial) as initial')
            ->whereIn('token', $tokenList)
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->findAll();

        if (empty($employees)) {
            return redirect()->back()->with(
                'error',
                'Tidak ada data karyawan.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | BUAT SPREADSHEET
    |--------------------------------------------------------------------------
    */

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

        // ==================================================
        // SHEET 1 - SUMMARY
        // ==================================================

        $summarySheet = $spreadsheet->getActiveSheet();

        $summarySheet->setTitle('Summary');


        // ==================================================
        // JUDUL SUMMARY
        // ==================================================

        $summarySheet->mergeCells('B2:I2');

        $summarySheet->setCellValue(
            'B2',
            'SUMMARY REKAPITULASI JAM LEMBUR'
        );


        // ==================================================
        // STYLING JUDUL
        // ==================================================

        $summarySheet->getStyle('B2:I2')->applyFromArray([

            'font' => [
                'bold' => true,
                'size' => 16,
            ],

            'alignment' => [

                'horizontal' =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,

                'vertical' =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,

            ],

        ]);


        // Tinggi baris judul
        $summarySheet
            ->getRowDimension(2)
            ->setRowHeight(30);

        // ==================================================
        // HEADER TABEL SUMMARY
        // ==================================================

        $summaryHeaders = [
            'No',
            'Nama',
            'Departemen',
            'Jumlah Pengajuan',
            'Total Jam Lembur',
            'Total Format Angka',
            'Total Format Menit',
            'Total Approved Jam Lembur'
        ];

        $summarySheet->fromArray(
            $summaryHeaders,
            null,
            'B5'
        );

        // ==================================================
        // STYLING HEADER SUMMARY
        // ==================================================

        $summarySheet->getStyle('B5:I5')->applyFromArray([

            'font' => [
                'bold' => true,
            ],

            'alignment' => [
                'horizontal' =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,

                'vertical' =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,

                'wrapText' => true,
            ],

            'fill' => [
                'fillType' =>
                \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,

                'startColor' => [
                    'rgb' => 'AEAEAE',
                ],
            ],

            'borders' => [
                'allBorders' => [
                    'borderStyle' =>
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],

        ]);

        $summarySheet->getRowDimension(5)
            ->setRowHeight(35);

        $summaryRow = 6;
        $summaryNo = 1;

        // ==================================================
        // TOTAL KESELURUHAN SUMMARY
        // ==================================================

        $grandTotalPengajuan = 0;
        $grandTotalJamMinutes = 0;
        $grandTotalFormatAngka = 0;
        $grandTotalFormatMenit = 0;
        $grandTotalApprovedMinutes = 0;

        /*
    |--------------------------------------------------------------------------
    | LOOP SETIAP KARYAWAN
    |--------------------------------------------------------------------------
    */

        foreach ($employees as $index => $employee) {

            /*
    |--------------------------------------------------------------------------
    | BUAT SHEET
    |--------------------------------------------------------------------------
    */

            // Buat sheet baru untuk setiap karyawan
            $sheet = $spreadsheet->createSheet();


            /*
    |--------------------------------------------------------------------------
    | NAMA SHEET
    |--------------------------------------------------------------------------
    */

            $sheetName = $employee['name'];

            // Maksimal nama sheet Excel adalah 31 karakter
            $sheetName = mb_substr($sheetName, 0, 31);

            // Hilangkan karakter yang tidak diperbolehkan Excel
            $sheetName = preg_replace(
                '/[\\\\\/\?\*\[\]\:]/',
                '',
                $sheetName
            );

            // Jika nama kosong
            if (empty($sheetName)) {

                $sheetName = 'Karyawan ' . ($index + 1);
            }

            $sheet->setTitle($sheetName);


            /*
    |--------------------------------------------------------------------------
    | AMBIL TOKEN MILIK KARYAWAN
    |--------------------------------------------------------------------------
    */

            $employeeTokens = $employeeModel
                ->select('token')
                ->where('name', $employee['name'])
                ->whereIn('token', $tokenList)
                ->findAll();


            /*
    |--------------------------------------------------------------------------
    | TOKEN LIST MILIK KARYAWAN
    |--------------------------------------------------------------------------
    */

            $employeeTokenList = array_unique(
                array_column(
                    $employeeTokens,
                    'token'
                )
            );


            /*
    |--------------------------------------------------------------------------
    | AMBIL DATA OVERTIME MILIK KARYAWAN
    |--------------------------------------------------------------------------
    */

            $employeeOvertime = [];

            if (!empty($employeeTokenList)) {

                $employeeOvertime = $overtimeModel
                    ->where(
                        'departement',
                        $departemen
                    )
                    ->where(
                        'date >=',
                        $tanggal_awal
                    )
                    ->where(
                        'date <=',
                        $tanggal_akhir
                    )
                    ->whereIn(
                        'token',
                        $employeeTokenList
                    )
                    ->orderBy(
                        'date',
                        'ASC'
                    )
                    ->findAll();
            }

            // ==================================================
            // HITUNG SUMMARY PER KARYAWAN
            // ==================================================

            $totalPengajuan = count($employeeOvertime);

            $totalJamLemburMinutes = 0;
            $totalFormatAngka = 0;
            $totalFormatMenit = 0;
            $totalApprovedMinutes = 0;
            $no = 1;


            foreach ($employeeOvertime as $row) {

                /*
    |--------------------------------------------------------------------------
    | HITUNG JAM LEMBUR
    |--------------------------------------------------------------------------
    */

                $start = strtotime($row['start_time']);
                $end   = strtotime($row['end_time']);

                $diffSeconds = $end - $start;

                $totalMinutesLembur = floor(
                    $diffSeconds / 60
                );



                /*
    |--------------------------------------------------------------------------
    | TOTAL JAM LEMBUR DALAM MENIT
    |--------------------------------------------------------------------------
    */

                $totalJamLemburMinutes +=
                    $totalMinutesLembur;


                /*
    |--------------------------------------------------------------------------
    | FORMAT ANGKA
    |--------------------------------------------------------------------------
    */

                $hours = floor(
                    $totalMinutesLembur / 60
                );

                $minutes =
                    $totalMinutesLembur % 60;


                $totalFormatAngka +=
                    $hours;


                /*
    |--------------------------------------------------------------------------
    | FORMAT MENIT
    |--------------------------------------------------------------------------
    */

                $totalFormatMenit +=
                    $minutes;


                /*
    |--------------------------------------------------------------------------
    | APPROVED JAM LEMBUR
    |--------------------------------------------------------------------------
    */

                if ($totalMinutesLembur > 240) {

                    $approvedTotalMinutes =
                        $totalMinutesLembur - 30;
                } else {

                    $approvedTotalMinutes =
                        $totalMinutesLembur;
                }


                $totalApprovedMinutes +=
                    $approvedTotalMinutes;
            }

            // ==================================================
            // FORMAT TOTAL JAM LEMBUR
            // ==================================================

            $totalJamHours = floor(
                $totalJamLemburMinutes / 60
            );

            $totalJamMinutes =
                $totalJamLemburMinutes % 60;


            $totalJamLemburFormatted = sprintf(
                '%02d:%02d',
                $totalJamHours,
                $totalJamMinutes
            );


            // ==================================================
            // FORMAT TOTAL APPROVED
            // ==================================================

            $totalApprovedHours = floor(
                $totalApprovedMinutes / 60
            );

            $totalApprovedMinuteSisa =
                $totalApprovedMinutes % 60;


            $totalApprovedFormatted = sprintf(
                '%02d:%02d',
                $totalApprovedHours,
                $totalApprovedMinuteSisa
            );

            // ==================================================
            // MASUKKAN DATA KE SUMMARY
            // ==================================================

            $summarySheet->setCellValue(
                'B' . $summaryRow,
                $summaryNo
            );

            $summarySheet->setCellValue(
                'C' . $summaryRow,
                $employee['name']
            );

            $summarySheet->setCellValue(
                'D' . $summaryRow,
                $departemen
            );

            $summarySheet->setCellValue(
                'E' . $summaryRow,
                $totalPengajuan
            );

            $summarySheet->setCellValue(
                'F' . $summaryRow,
                $totalJamLemburFormatted
            );

            $summarySheet->setCellValue(
                'G' . $summaryRow,
                $totalFormatAngka
            );

            $summarySheet
                ->getStyle('G' . $summaryRow)
                ->getNumberFormat()
                ->setFormatCode('0.00');

            $summarySheet->setCellValue(
                'H' . $summaryRow,
                $totalFormatMenit
            );

            $summarySheet
                ->getStyle('H' . $summaryRow)
                ->getNumberFormat()
                ->setFormatCode('0.00');

            $summarySheet->setCellValue(
                'I' . $summaryRow,
                $totalApprovedFormatted
            );

            // ==================================================
            // AKUMULASI TOTAL KESELURUHAN
            // ==================================================

            $grandTotalPengajuan += $totalPengajuan;

            $grandTotalJamMinutes +=
                $totalJamLemburMinutes;

            $grandTotalFormatAngka +=
                $totalFormatAngka;

            $grandTotalFormatMenit +=
                $totalFormatMenit;

            $grandTotalApprovedMinutes +=
                $totalApprovedMinutes;


            // Naik ke baris berikutnya
            $summaryRow++;
            $summaryNo++;


            /*
    |--------------------------------------------------------------------------
    | HEADER JUDUL
    |--------------------------------------------------------------------------
    */

            $sheet->mergeCells(
                'B1:L1'
            );

            $sheet->setCellValue(
                'B1',
                'REKAPITULASI JAM LEMBUR'
            );


            /*
    |--------------------------------------------------------------------------
    | DATA KARYAWAN
    |--------------------------------------------------------------------------
    */

            $sheet->setCellValue(
                'B2',
                'Nama'
            );

            $sheet->setCellValue(
                'C2',
                $employee['name']
            );


            $sheet->setCellValue(
                'B3',
                'Inisial'
            );

            $sheet->setCellValue(
                'C3',
                $employee['initial']
            );


            $sheet->setCellValue(
                'B4',
                'NIK'
            );

            $sheet->setCellValue(
                'C4',
                $employee['nik']
            );


            $sheet->setCellValue(
                'E2',
                'Departemen'
            );

            $sheet->setCellValue(
                'F2',
                $departemen
            );


            $sheet->setCellValue(
                'E3',
                'Periode'
            );

            $sheet->setCellValue(
                'F3',
                $tanggal_awal . ' s/d ' . $tanggal_akhir
            );


            /*
|--------------------------------------------------------------------------
| HEADER TABEL
|--------------------------------------------------------------------------
*/

            // Header utama yang merge vertikal
            $sheet->mergeCells('B6:B7'); // No
            $sheet->mergeCells('C6:C7'); // Tanggal
            $sheet->mergeCells('D6:D7'); // Departemen
            $sheet->mergeCells('E6:E7'); // Shift
            $sheet->mergeCells('F6:F7'); // Jam Mulai
            $sheet->mergeCells('G6:G7'); // Jam Selesai
            $sheet->mergeCells('H6:H7'); // Jam Lembur

            // Jumlah Lembur dalam Angka
            $sheet->mergeCells('I6:J6');

            // Header lainnya
            $sheet->mergeCells('K6:K7'); // Approved Jam Lembur
            $sheet->mergeCells('L6:L7'); // Token


            // Header utama
            $sheet->setCellValue('B6', 'No');
            $sheet->setCellValue('C6', 'Tanggal');
            $sheet->setCellValue('D6', 'Departemen');
            $sheet->setCellValue('E6', 'Shift');
            $sheet->setCellValue('F6', 'Jam Mulai');
            $sheet->setCellValue('G6', 'Jam Selesai');
            $sheet->setCellValue('H6', 'Jam Lembur');

            $sheet->setCellValue(
                'I6',
                'Jumlah Lembur dalam Angka'
            );

            $sheet->setCellValue(
                'K6',
                'Approved Jam Lembur'
            );

            $sheet->setCellValue(
                'L6',
                'Token'
            );


            // Sub-header
            $sheet->setCellValue(
                'I7',
                'Format Angka'
            );

            $sheet->setCellValue(
                'J7',
                'Format Menit'
            );

            /*
    |--------------------------------------------------------------------------
    | INISIALISASI TOTAL
    |--------------------------------------------------------------------------
    */

            $totalHours = 0;
            $totalMinutes = 0;

            $totalFormatAngka = 0;
            $totalFormatMenit = 0;

            $totalApproved = 0;


            /*
    |--------------------------------------------------------------------------
    | BARIS DATA DIMULAI DARI BARIS 7
    |--------------------------------------------------------------------------
    */

            $rowData = 8;


            /*
    |--------------------------------------------------------------------------
    | LOOP DATA LEMBUR KARYAWAN
    |--------------------------------------------------------------------------
    */

            foreach ($employeeOvertime as $row) {

                /*
    |--------------------------------------------------------------------------
    | HITUNG SELISIH WAKTU
    |--------------------------------------------------------------------------
    */

                $start = strtotime($row['start_time']);
                $end   = strtotime($row['end_time']);

                $diff = $end - $start;


                /*
    |--------------------------------------------------------------------------
    | HITUNG JAM DAN MENIT
    |--------------------------------------------------------------------------
    */

                $hours = floor($diff / 3600);

                $minutes = floor(
                    ($diff % 3600) / 60
                );


                /*
    |--------------------------------------------------------------------------
    | FORMAT JAM LEMBUR
    | Contoh: 5:30
    |--------------------------------------------------------------------------
    */

                $jamLembur = sprintf(
                    '%d:%02d',
                    $hours,
                    $minutes
                );


                /*
    |--------------------------------------------------------------------------
    | FORMAT ANGKA
    | Contoh: 5
    |--------------------------------------------------------------------------
    */

                $angka = $hours;


                /*
    |--------------------------------------------------------------------------
    | FORMAT MENIT
    | Contoh: 30
    |--------------------------------------------------------------------------
    */

                $menit = $minutes;


                /*
    |--------------------------------------------------------------------------
    | HITUNG APPROVED JAM LEMBUR
    |--------------------------------------------------------------------------
    */

                $totalMinutesLembur = ($hours * 60) + $minutes;

                if ($totalMinutesLembur > 240) {

                    // Lebih dari 4 jam → potong 30 menit istirahat
                    $approvedTotalMinutes = $totalMinutesLembur - 30;
                } else {

                    // 4 jam atau kurang → tidak ada potongan
                    $approvedTotalMinutes = $totalMinutesLembur;
                }

                $approvedHours = floor($approvedTotalMinutes / 60);

                $approvedMinutes = $approvedTotalMinutes % 60;

                $approvedJam = sprintf(
                    '%02d:%02d',
                    $approvedHours,
                    $approvedMinutes
                );


                /*
    |--------------------------------------------------------------------------
    | HITUNG TOTAL
    |--------------------------------------------------------------------------
    */

                // Total jam lembur
                $totalHours += $hours;

                // Total menit lembur
                $totalMinutes += $minutes;

                // Total format angka
                $totalFormatAngka += $angka;

                // Total format menit
                $totalFormatMenit += $menit;

                // Total approved jam lembur
                $totalApproved += $approvedTotalMinutes;


                /*
    |--------------------------------------------------------------------------
    | ISI DATA KE EXCEL
    |--------------------------------------------------------------------------
    */

                // NO
                $sheet->setCellValue(
                    'B' . $rowData,
                    $rowData - 7
                );

                // TANGGAL
                $sheet->setCellValue(
                    'C' . $rowData,
                    $row['date']
                );

                // DEPARTEMEN
                $sheet->setCellValue(
                    'D' . $rowData,
                    $row['departement']
                );

                // SHIFT
                $sheet->setCellValue(
                    'E' . $rowData,
                    $row['shift']
                );

                // JAM MULAI
                $sheet->setCellValue(
                    'F' . $rowData,
                    $row['start_time']
                );

                // JAM SELESAI
                $sheet->setCellValue(
                    'G' . $rowData,
                    $row['end_time']
                );

                // JAM LEMBUR
                $sheet->setCellValue(
                    'H' . $rowData,
                    $jamLembur
                );

                // FORMAT ANGKA
                $sheet->setCellValue(
                    'I' . $rowData,
                    $angka
                );

                // FORMAT MENIT
                $sheet->setCellValue(
                    'J' . $rowData,
                    $menit
                );

                // APPROVED JAM LEMBUR
                $sheet->setCellValue(
                    'K' . $rowData,
                    $approvedJam
                );

                // TOKEN
                $sheet->setCellValue(
                    'L' . $rowData,
                    $row['token']
                );


                /*
    |--------------------------------------------------------------------------
    | PINDAH KE BARIS BERIKUTNYA
    |--------------------------------------------------------------------------
    */

                $rowData++;
            }

            /*
|--------------------------------------------------------------------------
| KONVERSI TOTAL MENIT
|--------------------------------------------------------------------------
*/

            $totalHours += floor(
                $totalMinutes / 60
            );

            $totalMinutes = $totalMinutes % 60;

            // Total Approved masih dalam menit
            $totalApprovedHours = floor($totalApproved / 60);

            $totalApprovedMinutes = $totalApproved % 60;

            // Ubah menjadi format HH:MM
            $totalApprovedFormatted = sprintf(
                '%02d:%02d',
                $totalApprovedHours,
                $totalApprovedMinutes
            );


            /*
|--------------------------------------------------------------------------
| FORMAT TOTAL JAM LEMBUR
| Contoh: 20:30
|--------------------------------------------------------------------------
*/

            $totalJamLembur = sprintf(
                '%d:%02d',
                $totalHours,
                $totalMinutes
            );

            /*
|--------------------------------------------------------------------------
| BARIS TOTAL
|--------------------------------------------------------------------------
*/

            $sheet->mergeCells(
                'B' . $rowData . ':G' . $rowData
            );

            $sheet->setCellValue(
                'B' . $rowData,
                'Total'
            );

            // Total lembur
            $sheet->setCellValue(
                'H' . $rowData,
                $totalJamLembur
            );

            // Total format angka
            $sheet->setCellValue(
                'I' . $rowData,
                $totalFormatAngka
            );

            // Total format menit
            $sheet->setCellValue(
                'J' . $rowData,
                $totalFormatMenit
            );

            // Total approved
            $sheet->setCellValue(
                'K' . $rowData,
                $totalApprovedFormatted
            );

            // Token dikosongkan di baris total
            $sheet->setCellValue(
                'L' . $rowData,
                ''
            );

            /*
|--------------------------------------------------------------------------
| STYLE HEADER JUDUL
|--------------------------------------------------------------------------
*/

            $sheet->mergeCells('B1:L1');

            $sheet->getStyle('B1:L1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 14,
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet->getRowDimension(1)->setRowHeight(25);


            /*
|--------------------------------------------------------------------------
| STYLE INFORMASI KARYAWAN
|--------------------------------------------------------------------------
*/

            $sheet->getStyle('B2:F4')
                ->getAlignment()
                ->setVertical(
                    \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                );


            /*
|--------------------------------------------------------------------------
| BOLD LABEL INFORMASI
|--------------------------------------------------------------------------
*/

            $sheet->getStyle('B2:B4')
                ->getFont()
                ->setBold(true);

            $sheet->getStyle('E2:E3')
                ->getFont()
                ->setBold(true);


            /*
|--------------------------------------------------------------------------
| STYLE HEADER TABEL
|--------------------------------------------------------------------------
*/

            $sheet->getStyle('B6:L7')->applyFromArray([

                'font' => [
                    'bold' => true,
                ],

                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'wrapText'   => true,
                ],

                // WARNA ABU-ABU TERANG
                'fill' => [
                    'fillType' =>
                    \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,

                    'startColor' => [
                        'rgb' => 'AEAEAE',
                    ],
                ],

                'borders' => [
                    'allBorders' => [
                        'borderStyle' =>
                        \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],

            ]);


            /*
|--------------------------------------------------------------------------
| STYLE DATA
|--------------------------------------------------------------------------
*/

            if ($rowData > 7) {

                $sheet->getStyle(
                    'B7:L' . ($rowData - 1)
                )->applyFromArray([

                    'alignment' => [
                        'horizontal' =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,

                        'vertical' =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],

                    'borders' => [
                        'allBorders' => [
                            'borderStyle' =>
                            \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],

                ]);
            }


            /*
|--------------------------------------------------------------------------
| STYLE BARIS TOTAL
|--------------------------------------------------------------------------
*/

            $sheet->getStyle(
                'B' . $rowData . ':L' . $rowData
            )->applyFromArray([

                'font' => [
                    'bold' => true,
                ],

                'alignment' => [
                    'horizontal' =>
                    \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,

                    'vertical' =>
                    \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],

                'borders' => [
                    'allBorders' => [
                        'borderStyle' =>
                        \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],

            ]);


            /*
|--------------------------------------------------------------------------
| FORMAT ANGKA 2 DESIMAL
|--------------------------------------------------------------------------
*/

            $sheet->getStyle(
                'I7:K' . $rowData
            )
                ->getNumberFormat()
                ->setFormatCode('0.00');


            /*
|--------------------------------------------------------------------------
| AUTO WIDTH SEMUA KOLOM
|--------------------------------------------------------------------------
*/

            foreach (range('B', 'L') as $column) {

                $sheet->getColumnDimension($column)
                    ->setAutoSize(true);
            }


            /*
|--------------------------------------------------------------------------
| LEBAR KOLOM
|--------------------------------------------------------------------------
*/

            $sheet->getColumnDimension('B')
                ->setWidth(6);

            $sheet->getColumnDimension('C')
                ->setWidth(15);

            $sheet->getColumnDimension('D')
                ->setWidth(20);

            $sheet->getColumnDimension('E')
                ->setWidth(10);

            $sheet->getColumnDimension('F')
                ->setWidth(12);

            $sheet->getColumnDimension('G')
                ->setWidth(12);

            $sheet->getColumnDimension('H')
                ->setWidth(15);

            $sheet->getColumnDimension('I')
                ->setWidth(15);

            $sheet->getColumnDimension('J')
                ->setWidth(15);

            $sheet->getColumnDimension('K')
                ->setWidth(22);

            $sheet->getColumnDimension('L')
                ->setWidth(15);


            /*
|--------------------------------------------------------------------------
| TINGGI HEADER TABEL
|--------------------------------------------------------------------------
*/

            $sheet->getRowDimension(6)
                ->setRowHeight(30);
        }

        // ==================================================
        // FORMAT TOTAL JAM LEMBUR KESELURUHAN
        // ==================================================

        $grandTotalJamHours = floor(
            $grandTotalJamMinutes / 60
        );

        $grandTotalJamMinuteSisa =
            $grandTotalJamMinutes % 60;

        $grandTotalJamFormatted = sprintf(
            '%02d:%02d',
            $grandTotalJamHours,
            $grandTotalJamMinuteSisa
        );


        // ==================================================
        // FORMAT TOTAL APPROVED KESELURUHAN
        // ==================================================

        $grandTotalApprovedHours = floor(
            $grandTotalApprovedMinutes / 60
        );

        $grandTotalApprovedMinuteSisa =
            $grandTotalApprovedMinutes % 60;

        $grandTotalApprovedFormatted = sprintf(
            '%02d:%02d',
            $grandTotalApprovedHours,
            $grandTotalApprovedMinuteSisa
        );

        // ==================================================
        // BARIS TOTAL KESELURUHAN
        // ==================================================

        $summaryTotalRow = $summaryRow;

        $summarySheet->mergeCells(
            'B' . $summaryTotalRow .
                ':D' . $summaryTotalRow
        );

        $summarySheet->setCellValue(
            'B' . $summaryTotalRow,
            'TOTAL KESELURUHAN'
        );

        $summarySheet->setCellValue(
            'E' . $summaryTotalRow,
            $grandTotalPengajuan
        );

        $summarySheet->setCellValue(
            'F' . $summaryTotalRow,
            $grandTotalJamFormatted
        );

        $summarySheet->setCellValue(
            'G' . $summaryTotalRow,
            $grandTotalFormatAngka
        );

        $summarySheet->setCellValue(
            'H' . $summaryTotalRow,
            $grandTotalFormatMenit
        );

        $summarySheet->setCellValue(
            'I' . $summaryTotalRow,
            $grandTotalApprovedFormatted
        );

        $summarySheet
            ->getStyle(
                'G' . $summaryTotalRow .
                    ':H' . $summaryTotalRow
            )
            ->getNumberFormat()
            ->setFormatCode('0.00');

        $summarySheet
            ->getStyle(
                'B' . $summaryTotalRow .
                    ':I' . $summaryTotalRow
            )
            ->applyFromArray([

                'font' => [
                    'bold' => true,
                ],

                'alignment' => [
                    'horizontal' =>
                    \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,

                    'vertical' =>
                    \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],

                'borders' => [
                    'allBorders' => [
                        'borderStyle' =>
                        \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],

            ]);

        // ==================================================
        // BORDER SELURUH TABEL SUMMARY
        // ==================================================

        $summarySheet
            ->getStyle(
                'B5:I' . $summaryTotalRow
            )
            ->applyFromArray([

                'borders' => [
                    'allBorders' => [
                        'borderStyle' =>
                        \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],

            ]);

        // ==================================================
        // AUTO SIZE KOLOM SUMMARY
        // ==================================================

        foreach (range('B', 'I') as $column) {

            $summarySheet
                ->getColumnDimension($column)
                ->setAutoSize(true);
        }

        // ==================================================
        // ALIGNMENT DATA SUMMARY
        // ==================================================

        // Semua kolom selain Nama dibuat center
        $summarySheet
            ->getStyle(
                'B6:B' . ($summaryTotalRow - 1)
            )
            ->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            );

        $summarySheet
            ->getStyle(
                'D6:I' . ($summaryTotalRow - 1)
            )
            ->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            );


        // Kolom Nama dibuat rata kiri
        $summarySheet
            ->getStyle(
                'C6:C' . ($summaryTotalRow - 1)
            )
            ->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT
            );

        /*
    |--------------------------------------------------------------------------
    | NAMA FILE
    |--------------------------------------------------------------------------
    */

        $filename = 'Rekap_Lembur_All_' .
            preg_replace(
                '/[^A-Za-z0-9]/',
                '_',
                $departemen
            ) .
            '_' .
            date('Ymd_His') .
            '.xlsx';

        /*
    |--------------------------------------------------------------------------
    | DOWNLOAD
    |--------------------------------------------------------------------------
    */

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx(
            $spreadsheet
        );

        header(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        header(
            'Content-Disposition: attachment; filename="' .
                $filename .
                '"'
        );

        header(
            'Cache-Control: max-age=0'
        );

        $writer->save('php://output');

        exit;
    }
}
