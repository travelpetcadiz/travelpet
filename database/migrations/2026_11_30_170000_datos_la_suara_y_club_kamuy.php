<?php

use App\Models\Sitio;
use App\Support\DatosGuia;
use Illuminate\Database\Migrations\Migration;

// Pedido por Natalia el 30/11/2026: sitios para perros activos cerca de Jerez.
return new class extends Migration
{
    public function up(): void
    {
        // Base de datos vacía (tests o instalación nueva): no hay nada que añadir
        if (! Sitio::exists()) {
            return;
        }

        DatosGuia::crearOActualizar('Parque periurbano La Suara', 'Jerez de la Frontera', [
            'tipo' => 'Espacio',
            'subtipo' => 'Paseo / pinar',
            'admite_perros' => 'condiciones',
            'direccion' => 'Carretera de Cortes, km 20, junto a La Barca de la Florida',
            'zonas_permitidas' => 'Caminos del parque, con correa',
            'otras_condiciones' => 'Unas 218 hectáreas de pinar, eucaliptos y matorral junto al río Guadalete, con terreno llano y área recreativa con mesas. Es monte público y espacio natural protegido: lleva a tu mascota siempre con correa y recoge los excrementos',
            'sin_correa' => false,
            'verificado' => false,
            'fuente' => 'Junta de Andalucía (Portal Ambiental, Parque Periurbano La Suara); Turismo Andaluz (andalucia.org)',
            'fuente_oficial' => true,
            'fecha_comprobacion' => '2026-11-30',
        ]);

        DatosGuia::crearOActualizar('Club Canino Kamuy', 'Jerez de la Frontera', [
            'tipo' => 'Servicios',
            'subtipo' => 'Club de agility y adiestramiento',
            'admite_perros' => 'si',
            'direccion' => 'Barriada Los Albarizones, calle K, 3, 11406 Jerez de la Frontera',
            'contacto' => '649 91 93 71 - agilitykamuyjerez@gmail.com',
            'zonas_permitidas' => 'Pista de agility exterior de césped natural, con zona cubierta',
            'otras_condiciones' => 'Club de agility que organiza pruebas de la Real Sociedad Canina de España. Clases de agility, adiestramiento básico y avanzado, cachorros y preparación para competir. Hay que apuntarse a las clases. Horario por confirmar (en 2024 eran martes y jueves de 17:00 a 19:00): llama antes de ir',
            'verificado' => false,
            'fuente' => 'Directorios caninos (caninoteca.com, infoperros.es) y ficha de su prueba RSCE de septiembre de 2026 (agilix.dog)',
            'fuente_oficial' => false,
            'fecha_comprobacion' => '2026-11-30',
        ]);
    }

    public function down(): void
    {
        //
    }
};
