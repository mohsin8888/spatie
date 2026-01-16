<?php


namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateMail extends Mailable implements ShouldQueue

{
    use Queueable;

    public $employeeData; // array instead of model

    /**
     * Create a new message instance.
     *
     * @param array $employeeData
     */
    public function __construct(array $employeeData)
    {
       // dd($employeeData);
        $this->employeeData = $employeeData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Welcome to Our Company Rozee.pk')
                    ->view('emailsemp.update');
    }
}

