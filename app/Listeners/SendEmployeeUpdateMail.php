<?php
namespace App\Listeners;

use App\Events\EmployeeUpdated;
use App\Mail\UpdateMail;
use Illuminate\Support\Facades\Mail;

class SendEmployeeUpdateMail
{
    public function handle(EmployeeUpdated $event)
    {
        $data = $event->employeeData;
       
        Mail::to($data['email'])->send(new UpdateMail($data));
    }
}
