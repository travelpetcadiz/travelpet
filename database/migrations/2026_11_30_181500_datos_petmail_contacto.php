<?php

use App\Models\Sitio;
use App\Support\DatosGuia;
use Illuminate\Database\Migrations\Migration;

// Petmail (San Fernando): Instagram que pasó Natalia el 30/11/2026 y datos de directorios (Páginas Amarillas y otros).
return new class extends Migration
{
    public function up(): void
    {
        // Base de datos vacía (tests o instalación nueva): no hay nada que actualizar
        if (! Sitio::exists()) {
            return;
        }

        DatosGuia::actualizar('Petmail', 'San Fernando', [
            'contacto' => '956 09 45 51 · 639 93 67 35 · Instagram @pet_mail',
            'temporada' => 'Lunes, de 10:00 a 14:00 y de 17:00 a 21:00. Resto de días: por confirmar',
            'otras_condiciones' => 'Tienda de productos para mascotas: asesoramiento en nutrición, estética canina y felina, snacks naturales y pienso a domicilio',
            'fuente' => 'Instagram @pet_mail; Páginas Amarillas y directorios de tiendas de mascotas (30/11/2026)',
            'fecha_comprobacion' => '2026-11-30',
        ]);
    }

    public function down(): void
    {
        //
    }
};
