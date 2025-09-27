<?php

namespace App\Listeners;

use App\Events\ProviderOrder;
use App\Jobs\MailJob;
use App\Mail\MailOrder;
use App\Models\Admin;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendMail
{
    /**
     * Create the event listener.
     */

    public function __construct()
    {

    }

    /**
     * Handle the event.
     */
    public function handle(ProviderOrder $event): void
    {
        $admin= Admin::where('email','alsousiahmad14@gmail.com')->first();
      $email=$admin->email;
//        echo ($event->provider->name);
        dispatch(new MailJob($email,$event));

    }
}
