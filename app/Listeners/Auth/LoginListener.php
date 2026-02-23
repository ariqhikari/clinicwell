<?php

namespace App\Listeners\Auth;

use App\Models\Auth\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LoginListener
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
        //     ->event('login')
        //     ->log('Pengguna telah login ke aplikasi');
    }
}
