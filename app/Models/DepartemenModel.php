<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartemenModel extends Model
{
    protected $table = 'tb_departemen';
    protected $primaryKey = 'departemen';
    protected $allowedFields = ['departemen', 'kode_dept'];
}
