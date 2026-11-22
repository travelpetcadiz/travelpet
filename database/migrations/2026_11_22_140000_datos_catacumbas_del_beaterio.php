<?php

use App\Models\Sitio;
use App\Support\DatosGuia;
use Illuminate\Database\Migrations\Migration;

// Catacumbas del Beaterio (Cádiz): condiciones que el propio sitio mandó a Natalia por Instagram
// (@beateriocadiz) el 21/11/2026. Sin coordenadas: se ponen en el panel cuando se comprueben.
return new class extends Migration
{
    public function up(): void
    {
        // Base de datos vacía (tests o instalación nueva): no hay nada que añadir
        if (! Sitio::exists()) {
            return;
        }

        DatosGuia::crearOActualizar('Catacumbas del Beaterio', 'Cádiz', [
            'tipo' => 'Ocio',
            'subtipo' => 'Visita cultural',
            'direccion' => 'Calle Valverde, 3, 11004 Cádiz (casco antiguo)',
            'contacto' => 'Instagram @beateriocadiz',
            'admite_perros' => 'si',
            'tamano_maximo' => 'Sin límite de tamaño',
            'zonas_permitidas' => 'Toda la visita',
            'otras_condiciones' => 'Si coinciden varios perros, con correa. Al principio hay una escalinata, a tener en cuenta con perros mayores',
            'fuente' => 'El propio sitio, por Instagram (@beateriocadiz), 21/11/2026',
            'fecha_comprobacion' => '2026-11-21',
            'verificado' => true,
            'fuente_oficial' => true,
        ]);
    }

    public function down(): void
    {
        // Los cambios de datos no se deshacen
    }
};
