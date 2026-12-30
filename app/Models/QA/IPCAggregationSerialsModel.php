<?php

namespace App\Models\QA;

use CodeIgniter\Model;

class IPCAggregationSerialsModel extends Model
{
    protected $DBGroup = 'ci4qa';
    protected $table      = 'ipc_aggregation_serials';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'batch_number',
        'aggregation_code',
        'step',
        'serial_code',
        'ref',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
