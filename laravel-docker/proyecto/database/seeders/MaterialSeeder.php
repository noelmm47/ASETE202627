<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materiales = [
            ['tipo' => 'libro',   'titulo' => 'Cien años de soledad', 'autor' => 'García Márquez', 'anio' => 1967, 'isbn' => '978-0307474728', 'numero' => null, 'duracion_min' => null, 'disponible' => true],
            ['tipo' => 'libro',   'titulo' => 'El Quijote',           'autor' => 'Cervantes',      'anio' => 1605, 'isbn' => '978-8420412146', 'numero' => null, 'duracion_min' => null, 'disponible' => true],
            ['tipo' => 'revista', 'titulo' => 'National Geographic',  'autor' => 'NatGeo',         'anio' => 2024, 'isbn' => null, 'numero' => 245, 'duracion_min' => null, 'disponible' => true],
            ['tipo' => 'revista', 'titulo' => 'Muy Interesante',      'autor' => 'Zinet',          'anio' => 2024, 'isbn' => null, 'numero' => 512, 'duracion_min' => null, 'disponible' => true],
            ['tipo' => 'dvd',     'titulo' => 'El Padrino',           'autor' => 'Coppola',        'anio' => 1972, 'isbn' => null, 'numero' => null, 'duracion_min' => 175, 'disponible' => true],
            ['tipo' => 'dvd',     'titulo' => 'Blade Runner',         'autor' => 'Scott',          'anio' => 1982, 'isbn' => null, 'numero' => null, 'duracion_min' => 117, 'disponible' => true],
        ];

        foreach ($materiales as $m) {
            Material::create($m);
        }
    }
}