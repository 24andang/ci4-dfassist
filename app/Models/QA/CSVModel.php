<?php

namespace App\Models\QA;

use CodeIgniter\Model;

class CSVModel extends Model
{
    protected $DBGroup = 'ci4qa';
    protected $table      = 'barcode_csv';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'serial_code',
        'batch_number',
        'status',
        'aggregation_code',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
