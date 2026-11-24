<?php

namespace Database\Seeders;

use App\Models\PruebaFisica;
use Illuminate\Database\Seeder;

class PruebaFisicaSeeder extends Seeder
{
    /**
     * Pruebas físicas de Policía Municipal de Madrid (datos de ejemplo).
     * Para cada sexo: [marca para 0 puntos, marca para 10 puntos].
     * Los tiempos van en segundos (800 m: 3:45 = 225 s).
     */
    public function run(): void
    {
        $pruebas = [
            [
                'nombre' => 'Carrera de resistencia 800 m',
                'unidad' => 'segundos',
                'mayor_es_mejor' => false,
                'hombre' => [225, 115],   // 3:45 → 1:55
                'mujer' => [265, 155],    // 4:25 → 2:35
            ],
            [
                'nombre' => 'Velocidad 60 m',
                'unidad' => 'segundos',
                'mayor_es_mejor' => false,
                'hombre' => [11.20, 7.00],
                'mujer' => [12.50, 8.30],
            ],
            [
                'nombre' => 'Lanzamiento de balón medicinal',
                'unidad' => 'metros',
                'mayor_es_mejor' => true,
                'hombre' => [0.50, 10.50], // balón de 5 kg
                'mujer' => [0.50, 10.50],  // balón de 3 kg
            ],
            [
                'nombre' => 'Salto horizontal desde parado',
                'unidad' => 'metros',
                'mayor_es_mejor' => true,
                'hombre' => [1.15, 3.15],
                'mujer' => [0.85, 2.85],
            ],
            [
                'nombre' => 'Natación 25 m',
                'unidad' => 'segundos',
                'mayor_es_mejor' => false,
                'hombre' => [38.0, 10.0],
                'mujer' => [40.0, 12.0],
            ],
        ];

        foreach ($pruebas as $datos) {
            $prueba = PruebaFisica::updateOrCreate(
                ['nombre' => $datos['nombre']],
                ['unidad' => $datos['unidad'], 'mayor_es_mejor' => $datos['mayor_es_mejor']]
            );

            // Si se ejecuta otra vez, se borran los tramos viejos para no duplicarlos
            $prueba->baremos()->delete();

            foreach (['hombre', 'mujer'] as $sexo) {
                [$cero, $diez] = $datos[$sexo];
                $this->crearTramos($prueba, $sexo, $cero, $diez, $datos['mayor_es_mejor']);
            }
        }
    }

    // Crea los 11 tramos (de 0 a 10 puntos) de una prueba para un sexo
    private function crearTramos(PruebaFisica $prueba, string $sexo, float $cero, float $diez, bool $mayorEsMejor): void
    {
        // Marca necesaria para sacar "p" puntos (pasos iguales entre el 0 y el 10)
        $marca = fn (int $p) => round($cero + ($diez - $cero) * $p / 10, 2);

        for ($p = 0; $p <= 10; $p++) {
            if ($mayorEsMejor) {
                // Metros: cuanto más, mejor
                $min = $p === 0 ? 0 : $marca($p);
                $max = $p === 10 ? 9999 : $marca($p + 1);
            } else {
                // Tiempos: cuanto menos, mejor
                $min = $p === 10 ? 0 : $marca($p + 1);
                $max = $p === 0 ? 9999 : $marca($p);
            }

            $prueba->baremos()->create([
                'sexo' => $sexo,
                'marca_min' => $min,
                'marca_max' => $max,
                'puntuacion' => $p,
            ]);
        }
    }
}