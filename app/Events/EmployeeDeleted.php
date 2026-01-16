<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

 class EmployeeDeleted

{
    use Dispatchable, SerializesModels;

    public $employeeData;

    public function __construct(array $employeeData)
    {
       
        $this->employeeData = $employeeData;
    }
}
