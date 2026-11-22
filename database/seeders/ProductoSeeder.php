<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Cuaderno profesional 100 hojas', 'codigo' => 'CUA-001', 'categoria' => 'Cuadernos', 'marca' => 'Scribe', 'descripcion' => 'Raya, pasta dura', 'precio' => 45.00, 'stock' => 60],
            ['nombre' => 'Pluma BIC azul', 'codigo' => 'PLU-001', 'categoria' => 'Plumas', 'marca' => 'BIC', 'descripcion' => 'Punto mediano', 'precio' => 8.50, 'stock' => 200],
            ['nombre' => 'Resma papel bond carta', 'codigo' => 'PAP-001', 'categoria' => 'Papel', 'marca' => 'Report', 'descripcion' => '500 hojas', 'precio' => 120.00, 'stock' => 35],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}