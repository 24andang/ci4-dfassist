<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class EmergencyContactModel extends Model
{
    protected $DBGroup = 'users';
    protected $table      = 'emergency_contact';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';

    protected $allowedFields = [
        'initial',

        'emergency_name',
        'emergency_relationship',
        'emergency_address',
        'emergency_rt',
        'emergency_rw',
        'emergency_suburb',
        'emergency_district',
        'emergency_city',
        'emergency_province',
        'emergency_postal_code',
        'emergency_home_phone',
        'emergency_mobile_phone'
    ];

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
                'emergency_name',
                'emergency_relationship',
                'emergency_address',
                'emergency_suburb',
                'emergency_district',
                'emergency_city',
                'emergency_province'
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
