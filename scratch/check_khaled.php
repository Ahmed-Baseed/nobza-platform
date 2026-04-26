<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'khaled10@gmail.com')->first();
if (!$user) {
    echo "User not found.\n";
    exit;
}

if (Hash::check('password', $user->password)) {
    echo "Password 'password' WORKS for Khaled.\n";
} else {
    echo "Password 'password' FAILS for Khaled!\n";
}
