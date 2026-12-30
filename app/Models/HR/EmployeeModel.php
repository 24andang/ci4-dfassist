<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $DBGroup = 'users';
    protected $table            = 'employees';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'initial',
        'nik',
        'start_date',
        'employee_number',
        'current_position',
        'division',
        'employee_group',
        'employee_status',
        'bpjs_kt',
        'bpjs_kt_number',
        'bpjs_ks',
        'bpjs_ks_number',
        'insurance',
        'insurance_number',
        'bank_name',
        'account_number',
        'account_holder_name',
        'bpr_natasha',
        'bpr_natasha_number',
        'bpr_natasha_name',
        'npwp',
        'npwp_number',
        'npwp_address'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowCallbacks = true;
    protected $beforeInsert = ['capitalizeNama'];
    protected $beforeUpdate = ['capitalizeNama'];

    protected function capitalizeNama(array $data)
    {
        if (! isset($data['data'])) {
            return $data;
        }

        foreach (
            [
                'bank_name',
                'account_holder_name',
                'npwp_address',
                'bpr_natasha_name'
            ] as $field
        ) {

            if (isset($data['data'][$field])) {
                $data['data'][$field] = mb_convert_case(
                    $data['data'][$field],
                    MB_CASE_TITLE,
                    'UTF-8'
                );
            }
        }

        return $data;
    }
}
