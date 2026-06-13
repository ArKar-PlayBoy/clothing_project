<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$users = [
    'admin@chrome.com',
    'staff@chrome.com',
    'user@chrome.com',
    'arkar@gmail.com'
];

foreach ($users as $email) {
    $user = User::where('email', $email)->first();
    if ($user) {
        $user->password = 'password'; // Letting the 'hashed' cast do its job
        $user->save();
        echo "Reset password for $email\n";
    } else {
        echo "User $email not found\n";
    }
}
