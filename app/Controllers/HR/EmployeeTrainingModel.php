<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class EmployeeTrainingModel extends Model
{
    protected $DBGroup = 'users';
    protected $table            = 'employee_trainings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'employee_id',
        'name',
        'city',
        'organizer',
        'date_month_year',
        'certified'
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
                'name',
                'city',
                'organizer'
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
