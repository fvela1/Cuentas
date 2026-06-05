<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Type;
use App\Models\Bank;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Insertar Categorías de prueba
        $categorias = ['Propia', 'Terceros'];
        foreach ($categorias as $cat) {
            Category::create(['name' => $cat]);
        }

        // 2. Insertar Tipos de prueba
        $tipos = ['Tarjeta Crédito', 'GTQ Monetaria', 'GTQ Ahorro', 'US$ Ahorro', 'En Linea'];
        foreach ($tipos as $tipo) {
            Type::create(['name' => $tipo]);
        }

        // 3. Insertar Bancos de prueba
        $bancos = ['Banco Industrial', 'BAC Credomatic', 'Banco G&T Continental', 
                    'Banrural', 'Bamco Agricola Mercantil', 'Ficohsa'];
        foreach ($bancos as $banco) {
            Bank::create(['name' => $banco]);
        }
    }
}