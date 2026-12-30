<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class PersonalDataModel extends Model
{
    protected $DBGroup = 'users';
    protected $table      = 'personal_data'; // Ganti dengan nama tabel database Anda
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false; // Sesuaikan jika Anda menggunakan soft delete

    // Daftar field yang boleh diisi
    protected $allowedFields = [
        'initial',
        'nik',
        'photo',
        'id_number',
        'full_name',
        'nickname',
        'birth_place_date',
        'gender',
        'blood_type',
        'nationality',
        'religion',
        'family_status',

        'address_current',
        'rt_current',
        'rw_current',
        'suburb_current',
        'district_current',
        'city_current',
        'postal_code_current',
        'province_current',
        'ownership_current',

        'address_ktp',
        'rt_ktp',
        'rw_ktp',
        'suburb_ktp',
        'district_ktp',
        'city_ktp',
        'postal_code_ktp',
        'province_ktp',
        'ownership_ktp',

        'home_phone',
        'mobile_phone',
        'email'
    ];

    // Timestamp
    protected $useTimestamps = true; // Sesuaikan
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at'; // Hanya jika useSoftDeletes = true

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
                'nickname',
                'address_current',
                'suburb_current',
                'district_current',
                'city_current',
                'province_current',
                'address_ktp',
                'suburb_ktp',
                'district_ktp',
                'city_ktp',
                'province_ktp'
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
