<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class SkillModel extends Model
{
    protected $DBGroup = 'users';
    protected $table      = 'skills';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false; // Jika tidak menggunakan soft delete

    protected $allowedFields = [
        'initial',
        'user_id',
        'skill_type',
        'skill_level'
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
                'skill_type'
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
