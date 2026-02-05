<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoMovimiento;

class TipoMovimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'DTO SPSM',
            'URB SPSM',
            'DTO ALM',
            'URB ALM',
            'STOP SPSM',
            'SALE A MANTENIMIENTO'
        ];

        foreach ($types as $type) {
            TipoMovimiento::updateOrCreate(['nombre' => $type]);
        }
    }
}
