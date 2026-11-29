<?php

use App\Models\Sitio;
use App\Support\DatosGuia;
use App\Support\Wikimedia;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Log;

// 10 senderos de la lista que Natalia pidió revisar el 29/11/2026, con foto libre de Wikimedia Commons cuando la hay.
// Se quedan fuera los dudosos: Garganta Verde (necesita autorización y varias fuentes dicen que no admite perros),
// Subida al Picacho (puede necesitar autorización, y en esos recorridos de Los Alcornocales no se permiten perros)
// y Punta del Boquerón (la ficha de la Junta prohíbe el paso con perros, aunque el Ayuntamiento lo usa de acceso
// a la playa canina). El río Majaceite ya estaba en la guía.
// Datos de las fichas oficiales de cada sendero (Junta de Andalucía). Ninguna ficha habla de perros salvo la de
// Arroyo Mondragón («prohibido perros sueltos»): en espacios naturales, la norma general de la Junta es llevarlos atados.
return new class extends Migration
{
    private const FICHA_JUNTA = 'Ficha oficial del sendero (Junta de Andalucía, Ventana del Visitante); perro atado según la norma general de los espacios naturales de la Junta';

    // [nombre, municipio, archivo de Commons]
    private const FOTOS = [
        ['Sendero del río de la Miel', 'Algeciras', 'File:Río_de_la_miel_,Algeciras._tramo_de_sendero.jpg'],
        ['Sendero del río Guadalmesí', 'Tarifa', 'File:Vista_del_río_Guadalmesí.jpg'],
        ['Sendero del Acantilado (Torre del Tajo)', 'Barbate', 'File:Torre_del_Tajo._Barbate._01.jpg'],
        ['Sendero de Valdeinfierno', 'Los Barrios', 'File:Sendero_de_valdeinfierno._Los_barrios.jpg'],
        ['Sendero de la Calzada Romana (Benaocaz–Ubrique)', 'Ubrique', 'File:Calzada_Ubrique_-_Benaocaz_03.jpg'],
        ['Ruta de los molinos de agua de Santa Lucía', 'Vejer de la Frontera', 'File:Molino_El_Algarrobo_-_Santa_Lucía_-_Vejer_de_la_Frontera_-_P1450083.jpg'],
        ['Pinar de Roche', 'Conil de la Frontera', 'File:Sendero_en_el_Pinar_de_Roche.jpg'],
    ];

    public function up(): void
    {
        // Base de datos vacía (tests o instalación nueva): no hay nada que añadir
        if (! Sitio::exists()) {
            return;
        }

        $this->anadirSenderos();
        $this->anadirFotos();
    }

    private function anadirSenderos(): void
    {
        $comun = [
            'tipo' => 'Espacio',
            'subtipo' => 'Ruta / sendero',
            'admite_perros' => 'condiciones',
            'zonas_permitidas' => 'Todo el sendero, con correa',
            'sin_correa' => false,
            'verificado' => false,
            'fecha_comprobacion' => '2026-11-29',
        ];

        DatosGuia::crearOActualizar('Sendero del río de la Miel', 'Algeciras', [
            ...$comun,
            'direccion' => 'Sale de la barriada de El Cobre, por el carril junto al colegio Santa María del Cobre',
            'latitud' => 36.117411,
            'longitud' => -5.476942,
            'otras_condiciones' => 'Unos 2,4 km de ida, dificultad baja y mucha sombra, junto al río y entre molinos antiguos. Está en el Parque Natural Los Alcornocales y no necesita autorización: lleva a tu mascota con correa. No hay aparcamiento: deja el coche en el carril sin tapar la cancela',
            'fuente' => self::FICHA_JUNTA,
            'fuente_oficial' => true,
        ]);

        DatosGuia::crearOActualizar('Sendero del río Guadalmesí', 'Tarifa', [
            ...$comun,
            'direccion' => 'Área recreativa El Bujeo, en la N-340 (km 93)',
            'latitud' => 36.072533,
            'longitud' => -5.516639,
            'otras_condiciones' => 'Ruta circular de 6,6 km (unas 2 horas), dificultad baja y con bastante sombra. No necesita autorización. Lleva a tu mascota con correa. Aparcamiento de unas 50 plazas al inicio',
            'fuente' => self::FICHA_JUNTA,
            'fuente_oficial' => true,
        ]);

        DatosGuia::crearOActualizar('Sendero del Acantilado (Torre del Tajo)', 'Barbate', [
            ...$comun,
            'direccion' => 'Sale de la playa de la Hierbabuena (junto al puerto de Barbate) o de la A-2233, a 1 km de Barbate, y llega a Los Caños de Meca',
            'latitud' => 36.186578,
            'longitud' => -5.9376,
            'otras_condiciones' => 'Unos 7,2 km de ida (2 horas), dificultad baja, por el pinar y el borde del acantilado, pasando por la Torre del Tajo. No necesita autorización. Está en el Parque Natural La Breña y Marismas del Barbate: lleva a tu mascota con correa corta y lejos del borde',
            'fuente' => self::FICHA_JUNTA,
            'fuente_oficial' => true,
        ]);

        DatosGuia::crearOActualizar('Sendero Los Algarbes–Betijuelo', 'Tarifa', [
            ...$comun,
            'direccion' => 'Necrópolis de Los Algarbes: desde la N-340 (km 74), por la A-2325 hacia Punta Paloma y, pasado el camping Paloma, el primer camino a la derecha',
            'latitud' => 36.073789,
            'longitud' => -5.695342,
            'otras_condiciones' => 'Unos 5,6 km de ida (3 horas), dificultad media, con tramos de piedra suelta. No necesita autorización. En el Parque Natural del Estrecho los perros pueden ir por todos los senderos oficiales, siempre atados. Cuidado: hay ganado suelto',
            'fuente' => 'Ficha oficial del sendero (Junta de Andalucía); perro atado confirmado por email por el Punto de Información del Parque Natural del Estrecho (24/10/2026)',
            'fuente_oficial' => true,
        ]);

        DatosGuia::crearOActualizar('Sendero Puerto de las Presillas', 'Grazalema', [
            ...$comun,
            'direccion' => 'Sale del Puerto del Boyar (carretera A-372) y llega a Grazalema',
            'latitud' => 36.754444,
            'longitud' => -5.393931,
            'otras_condiciones' => 'Unos 4,3 km, dificultad media, por un terreno de roca caliza muy pedregoso. No está en la zona de reserva del parque, así que no necesita autorización. Está en el Parque Natural Sierra de Grazalema: lleva a tu mascota con correa',
            'fuente' => self::FICHA_JUNTA,
            'fuente_oficial' => true,
        ]);

        DatosGuia::crearOActualizar('Sendero de Valdeinfierno', 'Los Barrios', [
            ...$comun,
            'direccion' => 'Salida 73 de la A-381 y, desde allí, la vía de servicio en dirección a Los Barrios',
            'latitud' => 36.227583,
            'longitud' => -5.585625,
            'otras_condiciones' => 'Ruta circular de 5,2 km, dificultad baja, con sombra en la mitad del recorrido y un arroyo. No necesita autorización. Está en el Parque Natural Los Alcornocales: lleva a tu mascota con correa',
            'fuente' => self::FICHA_JUNTA,
            'fuente_oficial' => true,
        ]);

        DatosGuia::crearOActualizar('Sendero Arroyo Mondragón', 'Barbate', [
            ...$comun,
            'direccion' => 'Por la A-2233, en el km 17,4 desvío a San Ambrosio; a 1,8 km, pasado el área recreativa El Jarillo, junto al desvío al Palomar de la Breña',
            'latitud' => 36.205,
            'longitud' => -5.976111,
            'otras_condiciones' => 'Unos 3,6 km de ida (1 hora y media), dificultad baja, con sombra solo en algunos tramos. No necesita autorización. La ficha oficial prohíbe llevar perros sueltos: siempre con correa. Aparcamiento pequeño al inicio',
            'fuente' => 'Ficha oficial del sendero (Junta de Andalucía, Ventana del Visitante): «Prohibido perros sueltos»',
            'fuente_oficial' => true,
        ]);

        DatosGuia::crearOActualizar('Sendero de la Calzada Romana (Benaocaz–Ubrique)', 'Ubrique', [
            ...$comun,
            'direccion' => 'Sale de Benaocaz (parada de autobús de la A-2302) y llega a Ubrique, junto a la ermita de San Juan',
            'latitud' => 36.699258,
            'longitud' => -5.422489,
            'otras_condiciones' => 'Unos 3,3 km de ida, dificultad baja, por una antigua calzada empedrada con poca sombra. No necesita autorización. Está en el Parque Natural Sierra de Grazalema: lleva a tu mascota con correa. Hay ganado en el primer tramo',
            'fuente' => self::FICHA_JUNTA,
            'fuente_oficial' => true,
        ]);

        DatosGuia::crearOActualizar('Ruta de los molinos de agua de Santa Lucía', 'Vejer de la Frontera', [
            ...$comun,
            'direccion' => 'Santa Lucía, a unos 3 km de Vejer',
            'otras_condiciones' => 'Paseo corto por los antiguos molinos harineros y el acueducto de Santa Lucía. No hemos encontrado ninguna norma que limite los perros, pero es un camino rural con fincas y ganado: llévalo con correa',
            'fuente' => 'Escapada Rural (datos de la ruta); sin norma específica sobre perros',
            'fuente_oficial' => false,
        ]);

        DatosGuia::crearOActualizar('Pinar de Roche', 'Conil de la Frontera', [
            ...$comun,
            'subtipo' => 'Paseo / pinar',
            'zonas_permitidas' => 'Caminos del pinar, con correa',
            'direccion' => 'Entre Roche y La Barrosa; lo cruza el sendero GR-145',
            'otras_condiciones' => 'Pinar con caminos de arena, protegido como Zona de Especial Conservación. Las webs de rutas lo recomiendan para ir con perro. Lleva a tu mascota con correa. Ojo: en las calas de Roche no se admiten perros en ningún momento del año',
            'fuente' => 'Komoot (rutas aptas para perros en Conil) y topoguía del GR-145 (Diputación de Cádiz); ordenanza de playas de Conil',
            'fuente_oficial' => false,
        ]);
    }

    private function anadirFotos(): void
    {
        foreach (self::FOTOS as [$nombre, $municipio, $archivoCommons]) {
            $enlace = 'https://commons.wikimedia.org/wiki/'.$archivoCommons;

            // Si Wikimedia no responde, ese sitio se queda sin foto, pero la web se publica igual
            try {
                $sitio = DatosGuia::buscar($nombre, $municipio);
                if (! $sitio || $sitio->fotos()->where('publicada', true)->exists() || $sitio->fotos()->where('fuente_url', $enlace)->exists()) {
                    Log::warning("Foto de Wikimedia no añadida a «{$nombre}»: el sitio no existe o ya tiene foto.");

                    continue;
                }

                $datos = Wikimedia::datos($enlace);
                $ruta = $datos ? Wikimedia::descargar($datos['imagen_url']) : null;
                if (! $ruta) {
                    Log::warning("Foto de Wikimedia no añadida a «{$nombre}»: no se pudo descargar.");

                    continue;
                }

                $sitio->fotos()->create([
                    'archivo' => $ruta,
                    'descripcion' => $datos['titulo'],
                    'lugar' => $municipio,
                    'autor' => $datos['autor'],
                    'origen' => 'wikimedia',
                    'fuente_url' => $datos['fuente_url'],
                    'licencia' => $datos['licencia'],
                    'licencia_url' => $datos['licencia_url'],
                    'sin_personas' => true,
                    'publicada' => true,
                ]);
                usleep(1_500_000);
            } catch (Throwable $e) {
                Log::warning("Foto de Wikimedia no añadida a «{$nombre}»: {$e->getMessage()}");
            }
        }
    }

    public function down(): void
    {
        // Los cambios de datos no se deshacen
    }
};
