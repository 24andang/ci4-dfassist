<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class FamilySiblingModel extends Model
{
    protected $DBGroup = 'users';
    protected $table      = 'family_siblings';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';

    protected $allowedFields = [
        'family_parents_id',
        'sibling_name',
        'sibling_gender',
        'sibling_birth_date',
        'sibling_education',
        'sibling_job'
    ];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = null; // Tidak perlu updated_at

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
                'sibling_name',
                'sibling_education',
                'sibling_job'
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
