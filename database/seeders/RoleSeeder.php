<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['role_name' => 'Admin', 'role_description' => 'Administrator'],
            ['role_name' => 'Cashier', 'role_description' => 'kasir'],
            ['role_name' => 'Chef', 'role_description' => 'koki'],
            ['role_name' => 'Customer', 'role_description' => 'pelanggan'],

        ];

        DB::table('roles')->insert($roles);
    }
}
