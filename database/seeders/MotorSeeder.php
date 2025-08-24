<?php

namespace Database\Seeders;

use App\Models\Motor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Motor::create(['brand' => 'Honda', 'model' => 'Beat', 'price' => 18000000]);
        Motor::create(['brand' => 'Yamaha', 'model' => 'Mio', 'price' => 20000000]);
        // Tambah lebih banyak jika mau
    }
}
