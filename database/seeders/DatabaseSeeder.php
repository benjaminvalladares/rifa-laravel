<?php

namespace Database\Seeders;

use App\Models\Participante;
use App\Models\Premio;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario único del sistema (web y API): userupla / upla123
        User::updateOrCreate(
            ['usuario' => 'userupla'],
            ['name' => 'Usuario UPLA', 'email' => 'userupla@upla.cl', 'password' => 'upla123']
        );

        $participantes = [
            ['nombre' => 'Universidad', 'apellido' => 'Playa Ancha', 'numero_rifa' => 7,  'ciudad' => 'Valparaiso',   'categoria' => 'Grupo A'],
            ['nombre' => 'Camila',      'apellido' => 'Rojas',       'numero_rifa' => 15, 'ciudad' => 'Santiago',     'categoria' => 'Grupo B'],
            ['nombre' => 'Matias',      'apellido' => 'Soto',        'numero_rifa' => 23, 'ciudad' => 'Vina del Mar', 'categoria' => 'Grupo A'],
            ['nombre' => 'Valentina',   'apellido' => 'Munoz',       'numero_rifa' => 42, 'ciudad' => 'Concepcion',   'categoria' => 'Grupo C'],
        ];
        foreach ($participantes as $p) {
            Participante::updateOrCreate(['numero_rifa' => $p['numero_rifa']], $p);
        }

        $premios = [
            ['nombre' => 'Notebook',            'descripcion' => 'Notebook 15 pulgadas, 8 GB RAM',                 'estado' => 'disponible'],
            ['nombre' => 'Audifonos Bluetooth', 'descripcion' => 'Audifonos inalambricos con cancelacion de ruido', 'estado' => 'disponible'],
            ['nombre' => 'Gift Card $50.000',   'descripcion' => 'Tarjeta de regalo para tienda de tecnologia',    'estado' => 'entregado'],
        ];
        foreach ($premios as $p) {
            Premio::updateOrCreate(['nombre' => $p['nombre']], $p);
        }
    }
}
