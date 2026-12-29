<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (
            ! is_string($email) ||
            ! filter_var($email, FILTER_VALIDATE_EMAIL) ||
            ! is_string($password) ||
            mb_strlen($password) < 8 ||
            strlen($password) > 72 ||
            str_contains($password, "\0")
        ) {
            throw new RuntimeException(
                'Configure ADMIN_EMAIL e ADMIN_PASSWORD corretamente no arquivo .env.'
            );
        }

        User::firstOrCreate(
            ['email' => strtolower(trim($email))],
            [
                'name' => config('admin.name'),
                'password' => Hash::make($password),
            ]
        );
    }
}
