<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class FamilyParentsModel extends Model
{
    protected $DBGroup = 'users';
    protected $table      = 'family_parents';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';

    protected $allowedFields = [
        'initial',
        'nik',
        'father_name',
        'father_birth_date',
        'father_education',
        'father_job',
        'mother_name',
        'mother_birth_date',
        'mother_education',
        'mother_job'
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
                'father_name',
                'father_education',
                'father_job',
                'mother_name',
                'mother_education',
                'mother_job'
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
