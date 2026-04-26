<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$plain = 'password';
$hashedOnce = Hash::make($plain);
$user = new User();
$user->password = $hashedOnce;

echo "Hashed Once: $hashedOnce\n";
echo "In Model:    " . $user->password . "\n";

if ($hashedOnce === $user->password) {
    echo "NO DOUBLE HASHING DETECTED.\n";
} else {
    echo "DOUBLE HASHING DETECTED!\n";
}

if (Hash::check($plain, $user->password)) {
    echo "Password works.\n";
} else {
    echo "Password FAILS.\n";
}
