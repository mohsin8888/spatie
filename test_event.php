<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get the first user
$user = App\Models\User::first();

if ($user) {
    echo "Testing event with user: " . $user->name . "\n";
    
    // Dispatch the event
    event(new App\Events\UserRegistered($user));
    
    echo "Event dispatched successfully!\n";
    echo "Check storage/logs/laravel.log for the email log entry.\n";
} else {
    echo "No users found in database. Please create a user first.\n";
}