<?php

namespace App\Controllers\QA;

use App\Controllers\BaseController;
use App\Models\QA\AggregationBarcodeModel;
use App\Models\QA\BarcodeModel;
use App\Models\QA\CSVModel;
use App\Models\QA\IPCAggregationModel;
use App\Models\QA\IPCAggregationSerialsModel;
use DateTime;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class BarcodeController extends BaseController
{

    public function upload_2d_barcode()
    {

        return view('qa/upload_2d_barcode');
    }

    public function csv_barcode()
    {
        $barcodeModel = new BarcodeModel();
        $CSVModel = new CSVModel();
        $batchNo = $this->request->getPost('no-batch');
        $csvFile = $this->request->getFile('csv-file');
        $pcs = $this->request->getPost('pcs');

        $temp = $csvFile->getTempName();
        $openFile = fopen($temp, 'r');

        $i = 0;
        while (($row = fgetcsv($openFile)) !== false) {
            if ($i > 0) {
                $csvData[] = [
                    'serial_code' => $row[0],
                    'batch_number' => $batchNo,
                    'status' => 0
                ];
            }
            $i++;
        }
        fclose($openFile);

        if ($pcs == '77') {
            $packaging = 'Dus, 1 Tube @ 10 gr';
        } elseif ($pcs == '60') {
            $packaging = 'Dus, 1 Tube @ 20 gr';
        } elseif ($pcs == '75') {
            $packaging = 'Dus, 1 Pot @ 10 gr';
        } elseif ($pcs == '32') {
            $packaging = 'Dus, 1 Pot @ 15 gr';
        } else {
            session()->setFlashdata('message', 'Opsi tidak valid');
        }


        $data = [
            'batch_number'  => strtoupper($batchNo),
            'created_by'    => session()->get('inisial'),
            'pcs'           => $pcs,
            'packaging'     => $packaging,
            'mfg_date'      => $this->request->getPost('mfg-date'),
        ];

        $barcodeModel->insert($data);
        $CSVModel->insertBatch($csvData);

        return redirect()->back()->with('done', 'Mantab!');
    }

    public function barcode_scan()
    {
        $barcodeModel = new BarcodeModel();
        $CSVModel = new CSVModel();
        $batchFilter = $this->request->getPost('batch-filter');

        $data['no_batch'] = '';
        $data['serials'] = [];
        $data['batch_data'] = [];

        if ($batchFilter) {
            if ($barcodeModel
                ->where('batch_number', $batchFilter)
                ->where('closed_by !=', null)
                ->first()
            ) {
                return redirect()->back()->with('message', 'Batch sudah closed.');
            }

            if (!$barcodeModel
                ->where('batch_number', $batchFilter)
                ->first()) {
                return redirect()->back()->with('message', 'Batch tidak valid.');
            }

            $data['batch_data'] = $barcodeModel
                ->where('batch_number', $batchFilter)
                ->first();

            $data['serials'] = $CSVModel
                ->groupStart()
                ->where('batch_number', $batchFilter)
                ->where('status', 0)
                ->groupEnd()
                ->select('serial_code')
                ->findAll();
        }

        $data['batch_number'] = $barcodeModel
            ->groupStart()
            ->where('deleted_at', null)
            ->where('closed_by', null)
            ->groupEnd()
            ->findAll();

        return view('/qa/barcode_scan', $data);
    }

    private function generateRandom21()
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $result = '';
        for ($i = 0; $i < 21; $i++) {
            $result .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $result;
    }

    public function barcode_scan_submit()
    {
        $CSVModel = new CSVModel();
        $AggBarcodeModel = new AggregationBarcodeModel();
        $barcodeModel = new BarcodeModel();
        $serials = $this->request->getPost('serial');
        // $aggregation = $this->request->getPost('aggregation');
        $batchNumber = $this->request->getPost('batch_number');
        $productType = $this->request->getPost('product-type');
        $firstSerial = $serials[0] ?? '';
        $baseCode = preg_replace('/\(21\).*/', '', $firstSerial);
        $aggregation = $baseCode . '(21)' . $this->generateRandom21();

        if ($productType == 'ketengan') {
            $barcodeModel
                ->where('batch_number', $batchNumber)
                ->set('closed_by', session()->get('inisial'))
                ->update();
        }

        $masterBox = $AggBarcodeModel
            ->where('batch_number', $batchNumber)
            ->orderBy('master_box', 'DESC')
            ->first();

        $masterBoxNumber = $masterBox['master_box'] ?? null;

        if ($masterBoxNumber == null) {
            $masterBoxNumber = 1;
        } else {
            $masterBoxNumber++;
        }

        $data = [
            'aggregation_code' => $aggregation,
            'master_box' => $masterBoxNumber,
            'batch_number' => $batchNumber
        ];

        $AggBarcodeModel->insert($data);

        foreach ($serials as $serial) {
            $row = $CSVModel->where('serial_code', $serial)->first();
            if ($row && $row['status'] == 0) {
                $CSVModel->update($row['id'], [
                    'status' => 1,
                    'aggregation_code' => $aggregation
                ]);
            }
        }

        return redirect()->to('/qa/barcode-scan')->with('done', 'No master box: ' . $masterBoxNumber);
    }

    public function print_qrcode()
    {
        $AggBarcodeModel = new AggregationBarcodeModel();
        $aggregation = $this->request->getPost('aggregation-code');

        if ($aggregation) {
            $data = $AggBarcodeModel
                ->where('deleted_at', null)
                ->where('aggregation_code', $aggregation)
                ->first();
        } else {
            $data = $AggBarcodeModel
                ->where('deleted_at', null)
                ->orderBy('created_at', 'DESC')
                ->first();
        }

        if (!$data) {
            return "Aggregation code not found";
        }

        $aggCode = $data['aggregation_code'];

        $qrCode = new \Endroid\QrCode\QrCode($aggCode);
        $writer = new \Endroid\QrCode\Writer\PngWriter();

        $result = $writer->write(
            $qrCode,
            null,
            null,
            [
                'size' => 300
            ]
        );

        $dataUri = $result->getDataUri();

        return view('/qa/barcode_print', [
            'qrBase64'     => $dataUri,
            'batchNumber'  => $data['batch_number'],
            'masterBox'    => $data['master_box'],
            'initial' => session()->get('inisial')
        ]);
    }

    public function print_all_qrcode($bathcNumber)
    {
        $aggBarcodeModel = new AggregationBarcodeModel();
        $writer = new PngWriter();

        $rows = $aggBarcodeModel
            ->where('batch_number', $bathcNumber)
            ->orderBy('master_box', 'ASC')
            ->findAll();

        $data = [];
        foreach ($rows as $row) {
            $qrCode = new QrCode($row['aggregation_code']);
            $result = $writer->write(
                $qrCode,
                null,
                null,
                [
                    'size' => 300
                ]
            );
            $dataUri = $result->getDataUri();
            $singleData = [
                'qrcode'        => $dataUri,
                'batch'         => $row['batch_number'],
                'masterbox'     => $row['master_box'],
                'initial'       => session()->get('inisial')
            ];
            $data[] = $singleData;
        }
        return view('/qa/barcode_print_all', ['data' => $data]);
    }

    public function close_batch()
    {
        $barcodeModel = new BarcodeModel();
        $batchNumber = $this->request->getPost('closed-batch');

        $barcodeModel
            ->set('closed_by', session()->get('inisial'))
            ->where('batch_number', $batchNumber)
            ->update();

        return redirect()->to('/qa/barcode-scan')->with('message', 'Batch ' . $batchNumber . ' sudah closed.');
    }

    public function barcode_data()
    {
        $barcodeModel = new BarcodeModel();
        $AggBarcodeModel = new AggregationBarcodeModel();

        $data['batchNumber'] = $this->request->getPost('batch-number');

        $data['barcode'] = $barcodeModel
            ->where('deleted_at', null)
            ->findAll();

        $data['aggregation'] = [];

        if ($data['batchNumber']) {
            $data['aggregation'] = $AggBarcodeModel
                ->groupStart()
                ->where('deleted_at', null)
                ->where('batch_number', $data['batchNumber'])
                ->groupEnd()
                ->findAll();
        }

        return view('qa/barcode_data', $data);
    }

    public function excel_production($batch)
    {
        $CSVModel = new CSVModel();
        $AggBarcodeModel = new AggregationBarcodeModel();
        $barcodeModel = new BarcodeModel();

        $barcode = $barcodeModel
            ->where('batch_number', $batch)
            ->first();

        // Ambil data serial
        $serials = $CSVModel
            ->select('barcode_csv.*, barcode_aggregation.master_box')
            ->join('barcode_aggregation', 'barcode_aggregation.aggregation_code = barcode_csv.aggregation_code', 'left')
            ->groupStart()
            ->where('barcode_csv.batch_number', $batch)
            ->where('barcode_csv.aggregation_code !=', null)
            ->where('barcode_aggregation.master_box !=', null)
            ->groupEnd()
            ->orderBy('barcode_aggregation.master_box', 'ASC')
            ->findAll();

        // Kelompokkan serial berdasarkan aggregation_code
        $grouped = [];
        foreach ($serials as $row) {
            $grouped[$row['aggregation_code']][] = $row['serial_code'];
        }

        // Ambil master_box dari AggregationBarcodeModel
        $aggData = $AggBarcodeModel
            ->select('aggregation_code, master_box')
            ->whereIn('aggregation_code', array_keys($grouped))
            ->findAll();

        $aggMasterBoxMap = [];
        foreach ($aggData as $row) {
            $aggMasterBoxMap[$row['aggregation_code']] = $row['master_box'];
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Action');
        $sheet->setCellValue('B1', 'ID KEMASAN');
        $sheet->setCellValue('C1', 'Barcode');
        $sheet->setCellValue('D1', 'NIE');
        $sheet->setCellValue('E1', 'LOT NO');
        $sheet->setCellValue('F1', 'Exp Date');
        $sheet->setCellValue('G1', 'Batch No');
        $sheet->setCellValue('H1', 'DTIN');
        $sheet->setCellValue('I1', 'IS_ACTIVE');
        $sheet->setCellValue('J1', 'IS_SAMPLE');
        $sheet->setCellValue('K1', 'IS_REJECT');
        $sheet->setCellValue('L1', 'MFG DATE');
        $sheet->setCellValue('M1', 'SEKUNDER');
        $sheet->setCellValue('N1', 'TERSIER');

        $rowNum = 2;

        foreach ($grouped as $aggCode => $serialList) {
            foreach ($serialList as $serial) {
                $snie = explode('(90)', $serial);
                $enie = explode('(10)', $snie[1]);
                $sbatch = explode('(10)', $serial);
                $ebatch = explode('(17)', $sbatch[1]);
                $sdate = explode('(17)', $serial);
                $edate = explode('(21)', $sdate[1]);
                $getdate = DateTime::createFromFormat('ymd', $edate[0]);
                $expdate = $getdate->format('Y-m-d');

                $sheet->setCellValue('A' . $rowNum, 'create');
                $sheet->setCellValue('B' . $rowNum, $barcode['packaging']);
                $sheet->setCellValue('C' . $rowNum, $serial);
                $sheet->setCellValue('D' . $rowNum, $enie[0]);
                $sheet->setCellValue('E' . $rowNum, '0');
                $sheet->setCellValue('F' . $rowNum, $expdate);
                $sheet->setCellValue('G' . $rowNum, $ebatch[0]);
                $sheet->setCellValue('H' . $rowNum, '1E+13');
                $sheet->setCellValue('I' . $rowNum, 'TRUE');
                $sheet->setCellValue('J' . $rowNum, 'FALSE');
                $sheet->setCellValue('K' . $rowNum, 'FALSE');
                $sheet->setCellValue('L' . $rowNum, $barcode['mfg_date']);
                $sheet->setCellValue('M' . $rowNum, $aggCode);
                $sheet->setCellValue('N' . $rowNum, '0');
                $rowNum++;
            }
        }

        // Auto size
        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = "Production-{$batch}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function serial_check()
    {
        $AggBarcodeModel = new AggregationBarcodeModel();
        $CSVModel = new CSVModel();
        $IPCAggModel = new IPCAggregationModel();

        $aggCheck = $this->request->getPost('agg-code');
        $dataBatch = $AggBarcodeModel->where('aggregation_code', $aggCheck)->first();

        $data['serials'] = [];
        $data['aggCheck'] = [];
        if ($aggCheck) {

            if ($IPCAggModel
                ->groupStart()
                ->where('ref !=', null)
                ->where('aggregation_code', $aggCheck)
                ->groupEnd()
                ->first()
            ) {
                session()->setFlashdata('checked', 'Master box ini sudah pernah dicek.');
            }

            $data['serials'] = $CSVModel
                ->groupStart()
                ->where('aggregation_code', $aggCheck)
                ->where('deleted_at', null)
                ->groupEnd()
                ->findAll();

            $data['aggCheck'] = $AggBarcodeModel
                ->groupStart()
                ->where('aggregation_code', $aggCheck)
                ->where('checked_by', null)
                ->where('deleted_at', null)
                ->groupEnd()
                ->first();
        }

        $data['aggs'] = $AggBarcodeModel
            ->groupStart()
            ->where('checked_by', null)
            ->where('deleted_at', null)
            ->groupEnd()
            ->findAll();

        if ($dataBatch) {
            $data['awal'] = $IPCAggModel
                ->groupStart()
                ->where('ref !=', null)
                ->where('batch_number', $dataBatch['batch_number'])
                ->where('step', 'awal')
                ->groupEnd()
                ->findAll();

            $data['tengah'] = $IPCAggModel
                ->groupStart()
                ->where('ref !=', null)
                ->where('batch_number', $dataBatch['batch_number'])
                ->where('step', 'tengah')
                ->groupEnd()
                ->findAll();

            $data['akhir'] = $IPCAggModel
                ->groupStart()
                ->where('ref !=', null)
                ->where('batch_number', $dataBatch['batch_number'])
                ->where('step', 'akhir')
                ->groupEnd()
                ->findAll();
        }

        return view('qa/serial_check', $data);
    }

    public function ipc_sreial_check()
    {
        $IPCAggModel = new IPCAggregationModel();
        $IPCAggSerialsModel = new IPCAggregationSerialsModel();

        $serials = $this->request->getPost('ipc-serial');
        $aggCode = $this->request->getPost('aggregation-code');
        $step = $this->request->getPost('step');

        $aggData = [
            'product_name' => $this->request->getPost('product-name'),
            'batch_number' => $this->request->getPost('batch-number'),
            'step' => $step,
            'ref' => 1,
            'aggregation_code' => $aggCode,
            'master_box' => $this->request->getPost('master-box'),
            'pic' => session()->get('inisial')
        ];

        $aggSerialsData = [];
        foreach ($serials as $serial) {
            $serialData = [
                'batch_number' => $this->request->getPost('batch-number'),
                'aggregation_code' => $aggCode,
                'step' => $step,
                'ref' => 1,
                'serial_code' => $serial
            ];

            array_push($aggSerialsData, $serialData);
        }

        $IPCAggModel->insert($aggData);
        $IPCAggSerialsModel->insertBatch($aggSerialsData);

        return redirect()->back()->with('done', 'Data tersimpan.');
    }

    public function ipc_serial_excel($batch)
    {
        $IPCAggModel = new IPCAggregationModel();
        $IPCAggSerialsModel = new IPCAggregationSerialsModel();

        $ipcHeader = $IPCAggModel
            ->groupStart()
            ->where('ref !=', null)
            ->where('batch_number', $batch)
            ->groupEnd()
            ->first();
        if (!$ipcHeader) {
            return "Data tidak ditemukan.";
        }

        $steps = ['awal', 'tengah', 'akhir'];
        $spreadsheet = new Spreadsheet();

        foreach ($steps as $index => $step) {
            // Ambil data serial dan master_box via JOIN
            $serials = $IPCAggSerialsModel
                ->select('ipc_aggregation_serials.serial_code, ipc_aggregation_serials.aggregation_code, ipc_aggregation.master_box')
                ->join('ipc_aggregation', 'ipc_aggregation.aggregation_code = ipc_aggregation_serials.aggregation_code')
                ->where('ref !=', null)
                ->where('ipc_aggregation_serials.batch_number', $batch)
                ->where('ipc_aggregation_serials.step', $step)
                ->orderBy('ipc_aggregation.master_box')
                ->orderBy('ipc_aggregation_serials.id') // pastikan urut per master box
                ->findAll();

            if ($index > 0) {
                $sheet = new Worksheet($spreadsheet, ucfirst($step));
                $spreadsheet->addSheet($sheet, $index);
            } else {
                $sheet = $spreadsheet->getActiveSheet();
                $sheet->setTitle(ucfirst($step));
            }

            // Header Judul
            $sheet->mergeCells('A1:C1');
            $sheet->setCellValue('A1', 'LAMPIRAN CATATAN PEMERIKSAAN 2D BARCODE');
            $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Informasi produk
            $sheet->setCellValue('A3', 'Product: ' . $ipcHeader['product_name']);
            $sheet->setCellValue('B3', 'Batch: ' . $ipcHeader['batch_number']);
            $sheet->setCellValue('C3', 'Step: ' . ucfirst($step));

            // Header tabel
            $sheet->setCellValue('A5', 'Master Box');
            $sheet->setCellValue('B5', 'No');
            $sheet->setCellValue('C5', 'Hasil Pendeteksian Scanner');

            // Data isi
            $row = 6;
            $no = 1;
            $currentMasterBox = null;
            $startMergeRow = $row;

            foreach ($serials as $i => $item) {
                // Jika ganti master box, reset No dan merge master box sebelumnya
                if ($item['master_box'] !== $currentMasterBox) {
                    if ($currentMasterBox !== null && $row - 1 > $startMergeRow) {
                        $sheet->mergeCells("A{$startMergeRow}:A" . ($row - 1));
                        $sheet->getStyle("A{$startMergeRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                    }

                    // Set master box baru dan catat posisi awal merge
                    $currentMasterBox = $item['master_box'];
                    $startMergeRow = $row;
                    $no = 1;

                    $sheet->setCellValue("A{$row}", $currentMasterBox);
                }

                // Tetap isi baris
                $sheet->setCellValue("B{$row}", $no++);
                $sheet->setCellValue("C{$row}", $item['serial_code']);
                $row++;
            }

            // Merge master box terakhir
            if ($row - 1 > $startMergeRow) {
                $sheet->mergeCells("A{$startMergeRow}:A" . ($row - 1));
                $sheet->getStyle("A{$startMergeRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            }

            // Styling kolom (auto width dan border ringan opsional)
            foreach (range('A', 'C') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }

        $spreadsheet->setActiveSheetIndex(0);
        $fileName = "IPC-{$batch}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function aggregation_check()
    {
        $AggBarcodeModel = new AggregationBarcodeModel();
        $CSVModel = new CSVModel();
        $IPCAggModel = new IPCAggregationModel();

        $aggCheck = $this->request->getPost('agg-code');
        $dataBatch = $AggBarcodeModel->where('aggregation_code', $aggCheck)->first();

        $data['serials'] = [];
        $data['aggCheck'] = [];
        if ($aggCheck) {

            if ($IPCAggModel->where('aggregation_code', $aggCheck)->first()) {
                session()->setFlashdata('checked', 'Master box ini sudah pernah dicek.');
            }

            $data['serials'] = $CSVModel
                ->groupStart()
                ->where('aggregation_code', $aggCheck)
                ->where('deleted_at', null)
                ->groupEnd()
                ->findAll();

            $data['aggCheck'] = $AggBarcodeModel
                ->groupStart()
                ->where('aggregation_code', $aggCheck)
                ->where('checked_by', null)
                ->where('deleted_at', null)
                ->groupEnd()
                ->first();
        }

        $data['aggs'] = $AggBarcodeModel
            ->groupStart()
            ->where('checked_by', null)
            ->where('deleted_at', null)
            ->groupEnd()
            ->findAll();

        if ($dataBatch) {
            $data['awal'] = $IPCAggModel
                ->groupStart()
                ->where('batch_number', $dataBatch['batch_number'])
                ->where('step', 'awal')
                ->groupEnd()
                ->findAll();

            $data['tengah'] = $IPCAggModel
                ->groupStart()
                ->where('batch_number', $dataBatch['batch_number'])
                ->where('step', 'tengah')
                ->groupEnd()
                ->findAll();

            $data['akhir'] = $IPCAggModel
                ->groupStart()
                ->where('batch_number', $dataBatch['batch_number'])
                ->where('step', 'akhir')
                ->groupEnd()
                ->findAll();
        }

        return view('qa/aggregation_check', $data);
    }

    public function ipc_aggregation_check()
    {
        $IPCAggModel = new IPCAggregationModel();
        $IPCAggSerialsModel = new IPCAggregationSerialsModel();

        $serials = $this->request->getPost('ipc-serial');
        $aggCode = $this->request->getPost('aggregation-code');
        $step = $this->request->getPost('step');

        $aggData = [
            'product_name' => $this->request->getPost('product-name'),
            'batch_number' => $this->request->getPost('batch-number'),
            'step' => $step,
            'aggregation_code' => $aggCode,
            'master_box' => $this->request->getPost('master-box'),
            'pic' => session()->get('inisial')
        ];

        $aggSerialsData = [];
        foreach ($serials as $serial) {
            $serialData = [
                'batch_number' => $this->request->getPost('batch-number'),
                'aggregation_code' => $aggCode,
                'step' => $step,
                'serial_code' => $serial
            ];

            array_push($aggSerialsData, $serialData);
        }

        $IPCAggModel->insert($aggData);
        $IPCAggSerialsModel->insertBatch($aggSerialsData);

        return redirect()->back()->with('done', 'Data tersimpan.');
    }

    public function ipc_aggregation_excel($batch)
    {
        $IPCAggModel = new IPCAggregationModel();
        $IPCAggSerialsModel = new IPCAggregationSerialsModel();

        $ipcHeader = $IPCAggModel->where('batch_number', $batch)->first();
        if (!$ipcHeader) {
            return "Data tidak ditemukan.";
        }

        $steps = ['awal', 'tengah', 'akhir'];
        $spreadsheet = new Spreadsheet();

        foreach ($steps as $index => $step) {
            // Ambil data serial dan master_box via JOIN
            $serials = $IPCAggSerialsModel
                ->select('ipc_aggregation_serials.serial_code, ipc_aggregation_serials.aggregation_code, ipc_aggregation.master_box')
                ->join('ipc_aggregation', 'ipc_aggregation.aggregation_code = ipc_aggregation_serials.aggregation_code')
                ->where('ipc_aggregation_serials.batch_number', $batch)
                ->where('ipc_aggregation_serials.step', $step)
                ->orderBy('ipc_aggregation.master_box')
                ->orderBy('ipc_aggregation_serials.id') // pastikan urut per master box
                ->findAll();

            if ($index > 0) {
                $sheet = new Worksheet($spreadsheet, ucfirst($step));
                $spreadsheet->addSheet($sheet, $index);
            } else {
                $sheet = $spreadsheet->getActiveSheet();
                $sheet->setTitle(ucfirst($step));
            }

            // Header Judul
            $sheet->mergeCells('A1:C1');
            $sheet->setCellValue('A1', 'LAMPIRAN CATATAN PEMERIKSAAN 2D BARCODE');
            $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Informasi produk
            $sheet->setCellValue('A3', 'Product: ' . $ipcHeader['product_name']);
            $sheet->setCellValue('B3', 'Batch: ' . $ipcHeader['batch_number']);
            $sheet->setCellValue('C3', 'Step: ' . ucfirst($step));

            // Header tabel
            $sheet->setCellValue('A5', 'Master Box');
            $sheet->setCellValue('B5', 'No');
            $sheet->setCellValue('C5', 'Hasil Pendeteksian Scanner');

            // Data isi
            $row = 6;
            $no = 1;
            $currentMasterBox = null;
            $startMergeRow = $row;

            foreach ($serials as $i => $item) {
                // Jika ganti master box, reset No dan merge master box sebelumnya
                if ($item['master_box'] !== $currentMasterBox) {
                    if ($currentMasterBox !== null && $row - 1 > $startMergeRow) {
                        $sheet->mergeCells("A{$startMergeRow}:A" . ($row - 1));
                        $sheet->getStyle("A{$startMergeRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                    }

                    // Set master box baru dan catat posisi awal merge
                    $currentMasterBox = $item['master_box'];
                    $startMergeRow = $row;
                    $no = 1;

                    $sheet->setCellValue("A{$row}", $currentMasterBox);
                }

                // Tetap isi baris
                $sheet->setCellValue("B{$row}", $no++);
                $sheet->setCellValue("C{$row}", $item['serial_code']);
                $row++;
            }

            // Merge master box terakhir
            if ($row - 1 > $startMergeRow) {
                $sheet->mergeCells("A{$startMergeRow}:A" . ($row - 1));
                $sheet->getStyle("A{$startMergeRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            }

            // Styling kolom (auto width dan border ringan opsional)
            foreach (range('A', 'C') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }

        $spreadsheet->setActiveSheetIndex(0);
        $fileName = "IPC-{$batch}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    // TTAC 
    private function loginTTAC()
    {
        $loginUrl = 'https://ttac.pom.go.id/api/v3/auth/login';

        $credentials = [
            'email' => 'qa_dfa@yahoo.co.id',
            'password' => 'Dionfarma_2019'
        ];

        $payload = json_encode($credentials);

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $loginUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => $payload,
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if (curl_errno($curl)) {
            curl_close($curl);
            return false;
        }

        curl_close($curl);

        if ($httpCode == 200) {
            $result = json_decode($response, true);
            return $result['token'] ?? false;
        } else {
            return false;
        }
    }

    private function submitBarcodeTTAC($token, $aggregationCode, $barcodes)
    {
        $submitUrl = 'https://ttac.pom.go.id/api/v3/barcode/registerparent';

        $payload = [
            'token' => $token,
            'barcode' => $barcodes,
            'is_active' => true,
            'barcode_level' => 'sekunder',
            'parent' => $aggregationCode
        ];

        $jsonPayload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $submitUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => $jsonPayload,
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if (curl_errno($curl)) {
            curl_close($curl);
            return [
                'status' => false,
                'message' => curl_error($curl)
            ];
        }

        curl_close($curl);

        $result = json_decode($response, true);

        if ($httpCode == 200) {
            return [
                'status' => true,
                'response' => $result
            ];
        } else {
            return [
                'status' => false,
                'message' => $result['message'] ?? 'Unknown error',
                'full_response' => $result
            ];
        }
    }

    public function ttac()
    {
        $CSVModel = new CSVModel();
        $aggCode = $this->request->getPost('aggregation-ttac');

        $dataToSubmit = $CSVModel
            ->where('aggregation_code', $aggCode)
            ->findAll();

        if (empty($dataToSubmit)) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        // Ambil serial_code menjadi array
        $serialCodes = array_column($dataToSubmit, 'serial_code');

        // Login ke TTAC
        $token = $this->loginTTAC();

        if (!$token) {
            return redirect()->back()->with('error', 'Gagal login ke TTAC.');
        }

        // Submit barcode ke TTAC
        $submitResult = $this->submitBarcodeTTAC($token, $aggCode, $serialCodes);

        if ($submitResult['success']) {
            return redirect()->back()->with('success', 'Data berhasil dikirim ke TTAC!');
        } else {
            return redirect()->back()->with('error', 'Gagal kirim ke TTAC: ' . $submitResult['message']);
        }
    }
}
