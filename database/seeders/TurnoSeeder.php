<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TurnoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('turnos')->insert([
            [
                'nombre' => 'Diurno',
                'hora_inicio' => '06:00:00',
                'hora_fin' => '18:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Nocturno',
                'hora_inicio' => '18:00:00',
                'hora_fin' => '06:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}