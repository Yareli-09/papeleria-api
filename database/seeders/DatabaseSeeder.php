<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::updateOrCreate(
            ['codigo' => 'CUA-001'],
            [
                'nombre' => 'Cuaderno profesional 100 hojas',
                'categoria' => 'Cuadernos',
                'marca' => 'Scribe',
                'descripcion' => 'Raya, pasta dura',
                'precio' => 45,
                'stock' => 60,
            ]
        );
    }
}