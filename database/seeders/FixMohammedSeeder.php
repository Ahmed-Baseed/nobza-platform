<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FixMohammedSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'mohammed@example.com')->first();
        if ($user) {
            $user->password = Hash::make('password');
            $user->save();
        }
    }
}
