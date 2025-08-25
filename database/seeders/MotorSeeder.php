<?php

namespace Database\Seeders;

use App\Models\Motor;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    public function run(): void
    {
        $motors = [
            ['brand' => 'Honda', 'model' => 'Beat', 'price' => 18000000],
            ['brand' => 'Honda', 'model' => 'Vario', 'price' => 21000000],
            ['brand' => 'Honda', 'model' => 'CBR 150R', 'price' => 35000000],
            ['brand' => 'Yamaha', 'model' => 'Mio', 'price' => 20000000],
            ['brand' => 'Yamaha', 'model' => 'NMAX', 'price' => 35000000],
            ['brand' => 'Yamaha', 'model' => 'Aerox', 'price' => 25000000],
            ['brand' => 'Suzuki', 'model' => 'Satria F150', 'price' => 25000000],
            ['brand' => 'Suzuki', 'model' => 'Address', 'price' => 17000000],
            ['brand' => 'Kawasaki', 'model' => 'Ninja 250', 'price' => 70000000],
            ['brand' => 'Kawasaki', 'model' => 'Z250', 'price' => 60000000],
        ];

        foreach ($motors as $motor) {
            Motor::create($motor);
        }
    }
}
