<?php

namespace App\Models\QA;

use CodeIgniter\Model;

class BarcodeModel extends Model
{
    protected $DBGroup = 'ci4qa';
    protected $table      = 'barcode_data';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'batch_number',
        'created_by',
        'mfg_date',
        'packaging',
        'pcs',
        'closed_by',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
