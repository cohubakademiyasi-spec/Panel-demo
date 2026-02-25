<?php

namespace Database\Seeders;

use App\Models\Clinic;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClinicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Clinic::create([
            'name' => 'Idrok Soft',
            'address' => 'Uzbekistan Ferghana',
            'phone' => '+998950588681',
            'email' => 'idroksoft@gmail.com',
        ]);
    }
}
