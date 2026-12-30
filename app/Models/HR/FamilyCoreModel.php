<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class FamilyCoreModel extends Model
{
    protected $DBGroup = 'users';
    protected $table      = 'family_core';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';

    protected $allowedFields = [
        'initial',
        'nik',
        'spouse_name',
        'spouse_gender',
        'spouse_birth_date',
        'spouse_education',
        'spouse_job'
    ];

    protected $useTimestamps = true;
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
                'spouse_name',
                'spouse_education',
                'spouse_job'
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
