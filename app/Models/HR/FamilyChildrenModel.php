<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class FamilyChildrenModel extends Model
{
    protected $DBGroup = 'users';
    protected $table      = 'family_children';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';

    protected $allowedFields = [
        'family_core_id',
        'child_name',
        'child_gender',
        'child_birth_date',
        'child_education',
        'child_job'

    ];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = null; // Tidak perlu updated_at
}
