<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Group;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [
            [
                'name' => 'Logistik',
                'description' => 'Departemen yang mengurus pengiriman barang.'
            ],
            [
                'name' => 'Gudang',
                'description' => 'Departemen yang mengurus stok barang.'
            ],
            [
                'name' => 'Admin',
                'description' => 'Departemen administrasi umum.'
            ],
            [
                'name' => 'Management',
                'description' => 'Departemen manajemen perusahaan.'
            ],
        ];

        foreach ($groups as $group) {
            Group::firstOrCreate(['name' => $group['name']], $group);
        }
    }
}
