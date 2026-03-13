<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Mail;

class UserListener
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
    public function handle(object $event): void
    {
        $to = 'zainaliasghar12@gmail.com';
        $subject = 'User Registered';
        Mail::to($to)->send(new \App\Mail\UserMail($subject));
    }
}
