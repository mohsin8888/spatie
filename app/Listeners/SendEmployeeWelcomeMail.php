<?php

namespace App\Listeners;

use App\Events\EmployeeCreated;
use App\Mail\WelcomeMailemp;
use Illuminate\Support\Facades\Mail;

class SendEmployeeWelcomeMail
{
    /**
     * Handle the event.
     */
    public function handle(EmployeeCreated $event)
    {
         
        $data = $event->employeeData;
       
        // Queue email
       // Mail::to($data['email'])->queue(new WelcomeMailemp($data));
        Mail::to($data['email'])->send(new WelcomeMailemp($data));
    
    }
}
