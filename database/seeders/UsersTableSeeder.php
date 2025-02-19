<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id_no' => '000001',
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'number' => '34421',
                'role' => 'admin',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'id_no' => '000002',
                'name' => 'Share Holder',
                'email' => 'shareholder@shareholder.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'number' => '34421',
                'role' => 'share_holder',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'id_no' => '000003',
                'name' => 'Accountant',
                'email' => 'accountant@accountant.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'number' => '34421',
                'role' => 'accountant',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'id_no' => '000004',
                'name' => 'Treasurer',
                'email' => 'treasurer@treasurer.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'number' => '34421',
                'role' => 'treasurer',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'id_no' => '000005',
                'name' => 'Md Mizanur Rahman',
                'email' => 'mr7517218@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'number' => '34421',
                'role' => 'share_holder',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'id_no' => '000006',
                'name' => 'Reshi',
                'email' => 'reshikash300@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'number' => '34421',
                'role' => 'share_holder',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
        ]);
    }
}
