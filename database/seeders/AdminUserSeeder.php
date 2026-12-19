<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => config('rumahkain.admin_email')],
            [
                'name' => 'Admin Rumah Kain',
                'password' => config('rumahkain.admin_password'),
                'is_admin' => true,
            ],
        );
    }
}
