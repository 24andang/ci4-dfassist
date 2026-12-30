<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class OvertimeEmployeeModel extends Model
{
    protected $DBGroup = 'ci4hr';
    protected $table = 'overtime_employee';

    protected $allowedFields = ['token', 'departement', 'initial', 'name', 'nik',  'reason', 'created_by', 'reported_at', 'hr_approval'];
}
