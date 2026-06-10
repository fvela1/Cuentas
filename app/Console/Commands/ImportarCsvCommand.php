<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ImportarCsvCommand extends Command
{
    // El comando que ejecutarás en la terminal
    protected $signature = 'importar:csv';
    protected $description = 'Importa datos desde cuentas - Sheet1.csv a la tabla transactions';

    public function handle()
    {
        // Nombre exacto de tu archivo CSV
        $nombreArchivo = 'cuentas - Sheet1.csv'; 
        $rutaCompleta = storage_path('app/' . $nombreArchivo);

        if (!file_exists($rutaCompleta)) {
            $this->error("El archivo '{$nombreArchivo}' no existe en la carpeta storage/app/");
            return Command::FAILURE;
        }

        $this->info("Iniciando la importación en la tabla 'transactions'...");

        // 1. Desactivamos las llaves foráneas para evitar errores de tablas hijas/padres
        Schema::disableForeignKeyConstraints();

        $archivo = fopen($rutaCompleta, 'r');
        
        // Omitir la primera línea (cabeceras del CSV: ej. descripción, monto, etc.)
        $cabeceras = fgetcsv($archivo); 

        $insertados = 0;

        // 2. Leer el archivo fila por fila
        while (($fila = fgetcsv($archivo, 1000, ",")) !== FALSE) {
            
            // ⚠️ AQUÍ DEBES MAPEAR TUS COLUMNAS
            // Reemplaza 'columna_en_bd' por los nombres reales de los campos en tu tabla 'transactions'.
            // $fila[0] es la primera columna del CSV, $fila[1] la segunda, etc.
            DB::table('transactions')->insert([
                'category_id'    => $fila[0], 
                'type_id'        => $fila[1], 
                'bank_id'        => $fila[2], 
                'nombre'         => $fila[3],               // Ej: nombre de la tarjeta o cuenta
                'numero'         => $fila[4],   // Número de cuenta o tarjeta (opcional)
                'debito'         => $fila[5],   // Número de tarjeta de débito (opcional)
                // Si es una llave foránea, ahora pasará sin error
                // NOTA: No agregues 'created_at' ni 'updated_at'. 
                // Tu base de datos les pondrá la fecha actual automáticamente.
            ]);

            $insertados++;
        }

        fclose($archivo);

        // 3. Volvemos a activar las llaves foráneas por seguridad
        Schema::enableForeignKeyConstraints();

        $this->info("¡Listo! Se importaron {$insertados} transacciones correctamente.");
        return Command::SUCCESS;
    }
}