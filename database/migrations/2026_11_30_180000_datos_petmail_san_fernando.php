<?php

use App\Models\Sitio;
use App\Support\DatosGuia;
use Illuminate\Database\Migrations\Migration;

// Petmail (San Fernando): captura de Google Maps enviada por Natalia el 30/11/2026.
return new class extends Migration
{
    public function up(): void
    {
        // Base de datos vacía (tests o instalación nueva): no hay nada que añadir
        if (! Sitio::exists()) {
            return;
        }

        DatosGuia::crearOActualizar('Petmail', 'San Fernando', [
            'tipo' => 'Servicios',
            'subtipo' => 'Tienda de animales',
            'admite_perros' => 'si',
            'direccion' => 'C. Bolivia, 1A, 11100 San Fernando, Cádiz',
            'latitud' => 36.45167,
            'longitud' => -6.2166148,
            'otras_condiciones' => 'Servicios y horario: pendientes de confirmar',
            'verificado' => false,
            'fuente' => 'Google Maps (captura enviada por Natalia, 30/11/2026)',
            'fecha_comprobacion' => '2026-11-30',
        ], comarca: 'Bahía de Cádiz');
    }

    public function down(): void
    {
        //
    }
};
