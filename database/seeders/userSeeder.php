<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'     => 'Admin',
                'email'    => 'admin@gmail.com',
                'phone'    => '081234567890',
                'nik'      => '1234567890123456',
                'gender'   => 'male',
                'role'     => 'admin',
                'password' => bcrypt('password'),
            ],
            [
                'name'     => 'user',
                'email'    => 'user@gmail.com',
                'phone'    => '08123457890',
                'nik'      => '12345678903456',
                'gender'   => 'female',
                'role'     => 'user',
                'password' => bcrypt('password'),
            ],
        ]);

    }
}
