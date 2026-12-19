<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Turno;

class TurnoSeeder extends Seeder
{
    public function run(): void
    {
        Turno::firstOrCreate(
            ['nombre' => 'Diurno'],
            ['hora_inicio' => '06:00:00', 'hora_fin' => '18:00:00']
        );

        Turno::firstOrCreate(
            ['nombre' => 'Nocturno'],
            ['hora_inicio' => '18:00:00', 'hora_fin' => '06:00:00']
        );
    }
}