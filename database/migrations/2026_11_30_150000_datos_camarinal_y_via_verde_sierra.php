<?php

use App\Models\Sitio;
use App\Support\DatosGuia;
use Illuminate\Database\Migrations\Migration;

// Distancia y dificultad oficiales que Natalia pidió añadir el 30/11/2026:
// Faro de Camarinal (ficha de la Junta de Andalucía) y Vía Verde de la Sierra (Turismo de la Diputación de Cádiz).
return new class extends Migration
{
    public function up(): void
    {
        // Base de datos vacía (tests o instalación nueva): no hay nada que actualizar
        if (! Sitio::exists()) {
            return;
        }

        DatosGuia::actualizar('Faro de Camarinal y Torre de Gracia', 'Tarifa', [
            'otras_condiciones' => '1,7 km de ida, dificultad baja. Está en el Parque Natural del Estrecho: lleva a tu mascota con correa',
            'fuente' => 'Ficha oficial del sendero (Junta de Andalucía); Turismo Andaluz (andalucia.org), «5 actividades para hacer con tu perro si visitas Cádiz»',
            'fecha_comprobacion' => '2026-11-30',
        ]);

        DatosGuia::actualizar('Vía Verde de la Sierra (Puerto Serrano - Olvera)', 'Puerto Serrano', [
            'zonas_permitidas' => '36 km entre Puerto Serrano y Olvera, con el perro siempre atado',
            'otras_condiciones' => 'Dificultad media. Correa obligatoria.',
            'fuente' => 'Turismo de la Diputación de Cádiz (cadizturismo.com); https://www.fundacionviaverdedelasierra.es/la-via-verde-de-la-sierra-cadiz-sevilla/',
            'fuente_oficial' => true,
            'fecha_comprobacion' => '2026-11-30',
        ]);
    }

    public function down(): void
    {
        //
    }
};
