<?php

namespace App\Models\QA;

use CodeIgniter\Model;

class IPCAggregationModel extends Model
{
    protected $DBGroup = 'ci4qa';
    protected $table      = 'ipc_aggregation';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'product_name',
        'batch_number',
        'step',
        'aggregation_code',
        'master_box',
        'ref',
        'pic',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
