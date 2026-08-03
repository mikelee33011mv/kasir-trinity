<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'Admin1234'],
            [
            'password' => Hash::make('Admin1234'),
            'role' => 'admin',
            'name' => 'Mikael Viktor',
            'email' => 'mikaelviktor65@gmail.com',
            'status' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]
        
        );
        Db::table('users')->updateOrInsert(
        ['username' => 'Kasir123'],   
        [
            'password' => Hash::make('Kasir123'),
            'role' => 'kasir',
            'name' => 'Kasir User',
            'email' => null,
            'status' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]
        ); 
    }
}
