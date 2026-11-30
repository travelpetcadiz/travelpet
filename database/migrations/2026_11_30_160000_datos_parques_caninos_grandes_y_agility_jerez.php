<?php

use App\Models\Sitio;
use App\Support\DatosGuia;
use Illuminate\Database\Migrations\Migration;

// Pedido por Natalia el 30/11/2026: destacar los parques caninos más grandes de Jerez (para perros activos)
// y añadir el club de agility El Área Jerez. Superficies de las notas de prensa del Ayuntamiento de Jerez.
return new class extends Migration
{
    private const FUENTE_AYTO = 'Ayuntamiento de Jerez (jerez.es, parques caninos y notas de prensa)';

    public function up(): void
    {
        // Base de datos vacía (tests o instalación nueva): no hay nada que añadir
        if (! Sitio::exists()) {
            return;
        }

        DatosGuia::actualizar('Parque canino El Mirador', 'Jerez de la Frontera', [
            'zonas_permitidas' => 'Recinto vallado de unos 3.173 m² para que corran sueltos',
            'otras_condiciones' => 'Uno de los parques caninos más grandes de Jerez, con elementos de ejercicio para perros. Se entra por el propio Parque Mirador de Picadueñas',
            'sin_correa' => true,
            'fuente' => self::FUENTE_AYTO,
            'fecha_comprobacion' => '2026-11-30',
        ]);

        DatosGuia::actualizar('Parque canino Puertas del Sur', 'Jerez de la Frontera', [
            'zonas_permitidas' => 'Recinto vallado de unos 2.306 m² para que corran sueltos',
            'otras_condiciones' => 'Uno de los parques caninos más grandes de Jerez, con elementos de ejercicio para perros',
            'sin_correa' => true,
            'fuente' => self::FUENTE_AYTO,
            'fecha_comprobacion' => '2026-11-30',
        ]);

        DatosGuia::actualizar('Parque canino de La Marquesa', 'Jerez de la Frontera', [
            'zonas_permitidas' => 'Recinto vallado de unos 1.800 m² para que corran sueltos',
            'sin_correa' => true,
            'fuente' => self::FUENTE_AYTO,
            'fecha_comprobacion' => '2026-11-30',
        ]);

        DatosGuia::crearOActualizar('Club Canino El Área Jerez', 'Jerez de la Frontera', [
            'tipo' => 'Servicios',
            'subtipo' => 'Club de agility y adiestramiento',
            'admite_perros' => 'si',
            'direccion' => 'Instalaciones caninas municipales del Pago San José, Av. de las Mandarinas, 11406 Jerez de la Frontera',
            'contacto' => '699 31 64 16 - www.adiestradorcaninojerez.com',
            'zonas_permitidas' => 'Pista de agility',
            'otras_condiciones' => 'Club deportivo de agility reconocido por la Real Sociedad Canina de España. Clases de agility, pre-agility para empezar y adiestramiento. Organiza campeonatos. Para entrenar hay que apuntarse: llama antes de ir',
            'verificado' => false,
            'fuente' => 'Real Sociedad Canina de España (rsce.es, clubes de agility); Ayuntamiento de Jerez (notas de prensa 2022 y 2023)',
            'fuente_oficial' => true,
            'fecha_comprobacion' => '2026-11-30',
        ]);
    }

    public function down(): void
    {
        //
    }
};
