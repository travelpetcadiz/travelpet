<?php

use App\Models\Sitio;
use App\Support\DatosGuia;
use Illuminate\Database\Migrations\Migration;

// Manuela Romero González, cuidadora de mascotas: datos que mandó a Natalia por Messenger (02/12/2026).
// Particular: solo se publica la zona, nunca su dirección, y sin punto en el mapa.
return new class extends Migration
{
    public function up(): void
    {
        // Base de datos vacía (tests o instalación nueva): no hay nada que añadir
        if (! Sitio::exists()) {
            return;
        }

        DatosGuia::crearOActualizar('Manuela Romero González · Cuidadora de mascotas', 'Puerto Real', [
            'tipo' => 'Servicios',
            'subtipo' => 'Cuidadora de mascotas',
            'admite_perros' => 'si',
            'direccion' => 'Zona: Río San Pedro (Puerto Real)',
            'contacto' => '698 383 244 (llamadas y WhatsApp, mejor WhatsApp) · manuelaromerogonzalez8@gmail.com',
            'tamano_maximo' => 'Todos los tamaños y razas',
            'suplemento' => '15 € al día',
            'temporada' => 'Días sueltos, fines de semana o semanas: el tiempo que necesites',
            'otras_condiciones' => 'Cuida perros de todos los tamaños y razas, también con medicación o cuidados especiales. Le encantan los perros: su objetivo es que tengan unas buenas «vacaciones» mientras sus dueños disfrutan de las suyas, sabiendo que su peludo está feliz y bien cuidado.',
            'verificado' => false,
            'fuente' => 'Datos enviados por la cuidadora a TravelPet (02/12/2026)',
            'fecha_comprobacion' => '2026-12-02',
        ], comarca: 'Bahía de Cádiz');
    }

    public function down(): void
    {
        //
    }
};
