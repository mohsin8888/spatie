<?php

namespace App\Observers;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        
         if (!Role::where('name', 'Viewer')->exists()) {
            Role::create(['name' => 'Viewer']);
        }

        // Assign Viewer role to newly created user
        $user->assignRole('Viewer');
          
           Mail::to($user->email)->send(new WelcomeMail($user));
        //   Mail::to($user->email) ->later(now()->addMinutes(2), new WelcomeMail($user));
   
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
