<?php

namespace App\Listeners\Auth;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogoutListener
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
        // activity('auth')
        //     ->causedBy($event->user)
        //     ->performedOn($event->user)
        //     ->event('logout')
        //     ->log('Pengguna telah logout dari aplikasi');
    }
}
