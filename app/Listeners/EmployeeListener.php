<?php

namespace App\Listeners;

use App\Events\EmployeeCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Mail;




class EmployeeListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(EmployeeCreated $event): void
    {
        $msg = 'A new employee has been created successfully.';
        $subject = 'Employee Created';
        $to = 'zainaliasghar12@gmail.com';
        Mail::to($to)->send(new \App\Mail\EmployeeMail($msg, $subject));
    }
}
