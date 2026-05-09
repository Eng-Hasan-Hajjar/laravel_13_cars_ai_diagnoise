<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@car-diagnosis.com'],
            [
                'name'              => 'مدير النظام',
                'email'             => 'admin@car-diagnosis.com',
                'password'          => Hash::make('Admin@1234'),
                'is_admin'          => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Admin user created:');
        $this->command->info('   Email   : admin@car-diagnosis.com');
        $this->command->info('   Password: Admin@1234');
        $this->command->warn('   ⚠️  Change the password after first login!');
    }
}