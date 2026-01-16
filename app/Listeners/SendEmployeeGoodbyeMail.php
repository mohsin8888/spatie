<?php
namespace App\Listeners;

use App\Events\EmployeeDeleted;
use App\Mail\GoodbyeMail;
use Illuminate\Support\Facades\Mail;

class SendEmployeeGoodbyeMail
{
    public function handle(EmployeeDeleted $event)
    {
        $data = $event->employeeData;
       
        Mail::to($data['email'])->send(new GoodbyeMail($data));
    }
}
