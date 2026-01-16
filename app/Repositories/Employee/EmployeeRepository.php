<?php

namespace App\Repositories\Employee;

use App\Models\Employee;
use App\Repositories\BaseRepository;

class EmployeeRepository extends BaseRepository
{

    public function __construct(Employee $employee)
    {
    }

    public function getAll()
    {
        $employees = ''; 

        return $employees;
    }
}

?>