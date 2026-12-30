<?php

namespace App\Models\QA;

use CodeIgniter\Model;

class AggregationBarcodeModel extends Model
{
    protected $DBGroup = 'ci4qa';
    protected $table      = 'barcode_aggregation';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'aggregation_code',
        'master_box',
        'batch_number',
        'checked_by',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
