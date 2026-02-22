<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Set bcrypt passwords for assessment users so login works.
 * Sample DB has placeholder $P$ hashes; run: php artisan db:seed --class=AssessmentPasswordSeeder
 * All test users get password: "password"
 */
class AssessmentPasswordSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        DB::table('wp_users')->whereIn('user_login', [
            'admin',
            'john_customer',
            'jane_customer',
            'bob_customer',
        ])->update(['user_pass' => $password]);

        $this->command->info('Assessment users updated with bcrypt password: "password"');
    }
}
