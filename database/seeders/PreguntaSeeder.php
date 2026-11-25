<?php

namespace Database\Seeders;

use App\Models\Tema;
use Illuminate\Database\Seeder;

class PreguntaSeeder extends Seeder
{
    /**
     * Preguntas de ejemplo sacadas de los test de mi academia (5 temas x 10 preguntas).
     * Cada pregunta: [enunciado, [A, B, C], índice de la correcta (0 = A, 1 = B, 2 = C)]
     */
    public function run(): void
    {
        $temas = [
            [
                'tipo' => 'general', 'numero' => 1, 'titulo' => 'La Constitución Española de 1978',
                'preguntas' => [
                    ['El Título VII de la Constitución se denomina:',
                        ['De la Corona.', 'Economía y Hacienda.', 'Del Poder Judicial.'], 1],
                    ['De las siguientes, ¿cuál es una característica de la CE?',
                        ['Es la fuente primaria y esencial de todo el Derecho Constitucional español.', 'Son preceptos con rango superior cuya defensa se le atribuye al Tribunal Supremo.', 'No es una Constitución extensa.'], 0],
                    ['¿En qué año el Rey fue propuesto como sucesor al Título de Rey mediante la Ley de Sucesión?',
                        ['1975', '1969', '1947'], 1],
                    ['La reforma de la Constitución denominada agravada afecta:',
                        ['Al Título Preliminar y al Título II.', 'A la Sección I del Capítulo Segundo del Título I.', 'Las dos respuestas anteriores son correctas.'], 2],
                    ['Señale la proposición correcta, conforme determina el artículo 3 CE:',
                        ['El castellano es la lengua oficial del Estado. Todos tienen el deber de conocerla y el derecho a usarla.', 'El castellano es la lengua oficial del Estado. Todos los españoles tienen el deber de conocerla y el derecho a usarla.', 'El castellano es la lengua oficial de España. Todos los españoles el derecho a usarla.'], 1],
                    ['Poseen iniciativa de reforma constitucional:',
                        ['Las proposiciones de reforma que haga el Congreso, siempre que fueran presentadas por 1/4 parte de los Diputados.', 'Las proposiciones de reforma que haga el Congreso, siempre que fueran presentadas por 50 Diputados que no pertenezcan al mismo grupo parlamentario.', 'Ninguna respuesta es correcta.'], 2],
                    ['La Constitución hace referencia a la Economía y la Hacienda en su:',
                        ['Título VI.', 'Título VII.', 'Título VIII.'], 1],
                    ['¿Cuántas disposiciones transitorias tiene la Constitución Española?',
                        ['4 disposiciones transitorias.', '9 disposiciones transitorias.', '10 disposiciones transitorias.'], 1],
                    ['Cuando se propusiere la revisión parcial de la Constitución que afecte al Título II, se procederá a la aprobación del principio:',
                        ['Por mayoría de dos tercios de cada Cámara, y a la disolución inmediata de las Cortes.', 'Por mayoría absoluta de cada Cámara, y a la propuesta de disolución inmediata de las Cortes.', 'Por mayoría simple de cada Cámara, y a la disolución inmediata de las mismas.'], 0],
                    ['La Constitución establece los derechos y deberes fundamentales:',
                        ['En su Título II.', 'En su Título III.', 'En su Título I.'], 2],
                ],
            ],
            [
                'tipo' => 'general', 'numero' => 2, 'titulo' => 'Derechos y deberes fundamentales de la persona en la Constitución',
                'preguntas' => [
                    ['¿Frente a qué entidades protege el recurso de amparo constitucional?',
                        ['Frente a los poderes públicos del Estado, las Comunidades Autónomas, entes públicos territoriales y sus agentes.', 'Solo frente a los poderes públicos del Estado.', 'Frente a entidades privadas que presten servicios esenciales.'], 0],
                    ['Los españoles son iguales ante la ley, sin que pueda prevalecer discriminación alguna por razón de nacimiento, raza, sexo, religión, opinión o cualquier otra condición o circunstancia personal o social. ¿En qué artículo de la Constitución se encuentra regulado?',
                        ['Artículo 13.', 'Artículo 14.', 'Artículo 15.'], 1],
                    ['El derecho de petición:',
                        ['Puede hacerse de forma individual y colectiva.', 'No se reconoce.', 'Ninguna es correcta.'], 0],
                    ['¿Qué artículo del Título I recoge el principio de igualdad jurídica de los españoles ante la ley?',
                        ['El artículo 12.', 'El artículo 11.', 'El artículo 14.'], 2],
                    ['¿Qué artículo de la Constitución recoge el secreto de las comunicaciones?',
                        ['El artículo 22.', 'El artículo 24.', 'El artículo 18.'], 2],
                    ['Según se establece en el artículo 25 de la Constitución Española:',
                        ['Todas las personas tienen derecho a obtener la tutela efectiva de Jueces y Tribunales en el ejercicio de sus derechos e intereses legítimos, sin que, en ningún caso, pueda producirse indefensión.', 'Todos tienen derecho al Juez ordinario predeterminado por la ley, a la defensa y a la asistencia de letrado, a declarar contra sí mismos y a no declararse culpables.', 'Nadie puede ser condenado o sancionado por acciones u omisiones que en el momento de producirse no constituyan delito, falta o infracción administrativa, según la legislación vigente en aquel momento.'], 2],
                    ['¿En qué ley se encuentra regulado el Defensor del Pueblo?',
                        ['Ley Orgánica 1/1981, de 6 de abril, reguladora del Defensor del Pueblo.', 'Ley Orgánica 3/1981, de 6 de abril, reguladora del Defensor del Pueblo.', 'Ley Orgánica 2/1982, de 6 de abril, reguladora del Defensor del Pueblo.'], 1],
                    ['¿Cuál de las siguientes es una incompatibilidad del cargo de Defensor del Pueblo?',
                        ['Ser elegido por las Cortes Generales.', 'Ejercer un mandato representativo o pertenecer a un sindicato.', 'Tener experiencia previa en la Administración Pública.'], 1],
                    ['¿En qué artículo de la Constitución Española de 1978 se contiene el derecho a la libertad y seguridad individual?',
                        ['En el artículo 18.', 'En el artículo 20.', 'En el artículo 17.'], 2],
                    ['Según el artículo 15 de la Constitución, la pena de muerte está abolida salvo lo que dispongan las leyes militares en tiempos de guerra. Por lo tanto, se deduce que:',
                        ['Según la Constitución Española la pena de muerte no está abolida.', 'Según la legislación militar sí está abolida (Ley Orgánica 11/1995, de 27 de noviembre).', 'Ambas son correctas.'], 1],
                ],
            ],
            [
                'tipo' => 'general', 'numero' => 3, 'titulo' => 'La Corona. Las Cortes Generales',
                'preguntas' => [
                    ['Señale la respuesta correcta respecto al municipio:',
                        ['Cada municipio solo podrá pertenecer a una sola provincia.', 'Cada municipio solo podrá pertenecer a una sola Comunidad Autónoma.', 'Cada municipio podrá pertenecer a una o dos provincias.'], 0],
                    ['El artículo 144 de la Constitución reconoce el acceso a la autonomía de:',
                        ['Las provincias limítrofes con características históricas, culturales y económicas comunes.', 'Los territorios que no están integrados en la organización provincial.', 'Las provincias singulares con entidad regional histórica.'], 1],
                    ['El control parlamentario de las Comunidades Autónomas corresponde a:',
                        ['Las Cortes Generales.', 'El Defensor del Pueblo.', 'El Gobierno.'], 0],
                    ['El Senado es la Cámara de representación:',
                        ['Provincial.', 'Proporcional.', 'Territorial.'], 2],
                    ['Según el artículo 68 de la Constitución, las elecciones tendrán lugar desde la terminación del mandato:',
                        ['Entre los treinta y los sesenta días.', 'Entre los veinticinco y los noventa días.', 'Entre el vigésimo quinto día y el trigésimo día.'], 0],
                    ['¿Qué tipo de tutela se establece si no hay tutor testamentario ni tutor legítimo?',
                        ['Tutela legítima.', 'Tutela automática, asumida por el Consejo de Ministros.', 'Tutela dativa, nombrada por las Cortes Generales.'], 2],
                    ['¿En qué caso pueden ser Regente y tutor del Rey una misma persona?',
                        ['En todos, ya que la Regencia implica también la tutela del Rey.', 'Cuando las Cortes Generales lo determinen.', 'Cuando recae en el padre, madre o ascendiente directo del Rey.'], 2],
                    ['¿Pueden acumularse en una misma persona los cargos de tutor y Regente?',
                        ['No, tendrán que ser personas distintas.', 'Sí, pero únicamente en la madre o el padre.', 'Sí, en el padre, madre o ascendientes directos del Rey.'], 2],
                    ['¿Qué efecto tiene el refrendo?',
                        ['Confiere validez al acto refrendado.', 'Implanta la responsabilidad en el Rey.', 'Traslada la responsabilidad a las Cortes Generales.'], 0],
                    ['Según el artículo 137 CE, el acceso a la autonomía es:',
                        ['Un derecho.', 'Una obligación.', 'Las dos respuestas son correctas.'], 0],
                ],
            ],
            [
                'tipo' => 'especifico', 'numero' => 1, 'titulo' => 'El fenómeno de la marginación',
                'preguntas' => [
                    ['En un determinado colectivo se pueden establecer diferentes grados o niveles de afección dentro de la exclusión social. ¿Cuántos y cuáles son?',
                        ['Tres grados o niveles: pobres, marginados y desviados.', 'Tres grados o niveles: pobres, marginados y vulnerables.', 'Dos grados o niveles: pobres y marginados.'], 0],
                    ['El movimiento okupa desarrolla un tipo de marginación denominada:',
                        ['Cultural.', 'Evasiva.', 'Alternativa.'], 2],
                    ['Son efectos de la marginación:',
                        ['La tolerancia y el desprecio.', 'La mendicidad y la drogodependencia.', 'La empatía.'], 1],
                    ['Aquella situación que vive un individuo o grupo, que no le permite tener acceso a un estándar medio de calidad de vida, quedando excluido de determinados sectores de la sociedad a la que pertenece, es la definición del concepto:',
                        ['Exclusión social o marginación.', 'Umbral de pobreza.', 'Desviación.'], 0],
                    ['La marginación a la que son sometidos los inmigrantes extranjeros es:',
                        ['Objetiva.', 'Subjetiva.', 'Cultural.'], 0],
                    ['Un delincuente o una prostituta cometen lo que se denomina:',
                        ['Marginación evasiva.', 'Marginación justificativa.', 'Marginación alternativa.'], 0],
                    ['La gerontofobia NO es:',
                        ['Aversión a envejecer.', 'Aversión a los ancianos.', 'Aversión a las personas de la tercera edad.'], 0],
                    ['¿Cuál NO es un efecto de la marginación?',
                        ['Integración social.', 'Aumento de la alarma social.', 'Surgimiento de movimientos xenófobos.'], 0],
                    ['Si discriminamos a un anciano por su edad, nos encontramos ante un caso de:',
                        ['Ancianofobia.', 'Gerontofobia.', 'Aporofobia.'], 1],
                    ['Dentro de las relaciones recíprocas que se producen entre los inmigrantes y la sociedad receptora, ¿qué es la asimilación?',
                        ['Se genera una nueva identidad cultural en la que la fusión se produce a partir de lo que vayan aportando los diferentes sectores de la población, tanto autóctona como inmigrante.', 'Tanto inmigrantes como nativos se adhieren a principios básicos de convivencia, manteniendo sus identidades.', 'Es una adaptación únicamente por parte de los grupos minoritarios a la lengua, valores, normas y señas de identidad de la cultura dominante, junto con un abandono de su propia cultura.'], 2],
                ],
            ],
            [
                'tipo' => 'especifico', 'numero' => 2, 'titulo' => 'Técnicas de tráfico',
                'preguntas' => [
                    ['¿Cómo podemos definir la velocidad media del tráfico?',
                        ['Es el resultado de dividir el total del espacio recorrido por el total del tiempo invertido en recorrerlo.', 'Es la media de las velocidades de todos los vehículos que marchan por una vía o zona determinada.', 'Es la media de las velocidades medias de recorrido de un trayecto de los autobuses de transporte colectivo.'], 0],
                    ['¿Desde qué dos puntos de vista podemos definir el concepto de tráfico?',
                        ['Físico y técnico.', 'Físico y jurídico.', 'Jurídico y técnico.'], 1],
                    ['Índice de congestión: ¿cuántos niveles de servicio utiliza la DGT?',
                        ['4', '5', '6'], 1],
                    ['¿Cómo podemos definir la intensidad?',
                        ['El número de vehículos que pasan por un punto o tramo de una vía en una unidad de tiempo.', 'Es la media de la suma de las intensidades de todos los días del año.', 'La que existe en la hora en que mayor número de vehículos circulan por una vía.'], 0],
                    ['Para medir la calidad del flujo vehicular se usa el concepto de:',
                        ['Nivel de servicio.', 'Capacidad.', 'Intensidad.'], 0],
                    ['Existen factores que afectan a la capacidad de la vía. ¿Cuál está relacionado con las características de la vía?',
                        ['Obstáculos laterales en la calzada.', 'Distribución de los carriles en la calzada.', 'Estacionamientos indebidos.'], 1],
                    ['¿Qué nivel de servicio es el amarillo?',
                        ['Circulación intensa. Disminución de la velocidad hasta 50 km/h, provocada por el número de vehículos que circulan.', 'Circulación discontinua. Velocidad inferior a 40 km/h, que provoca retenciones acordeónicas.', 'Circulación saturada. Paradas reiteradas y prolongadas. Retenciones que alcanzan más de 500 metros.'], 0],
                    ['¿Qué entendemos por circulación discontinua?',
                        ['Al tipo de circulación sin elementos fijos externos al flujo de tráfico, como los semáforos, que producen interrupciones en el mismo.', 'Cuando existen elementos fijos que producen interrupciones periódicas en la circulación vial.', 'Al tipo de circulación sin elementos fijos externos al flujo de tráfico, como los semáforos, y que no producen interrupciones en el mismo.'], 1],
                    ['Respecto al índice de congestión, con carácter general, ¿cuántos niveles de servicio establece el manual de capacidad?',
                        ['4', '6', '8'], 1],
                    ['¿Qué es la regulación del tráfico?',
                        ['La exigencia del cumplimiento de las reglas de preferencia de paso.', 'La posibilidad de las diferentes prioridades de paso.', 'El derecho al cumplimiento de las reglas de preferencia de paso.'], 0],
                ],
            ],
        ];

        foreach ($temas as $datos) {
            // Crea el tema si no existe, o le pone el título de la academia si ya existe
            $tema = Tema::updateOrCreate(
                ['tipo' => $datos['tipo'], 'numero' => $datos['numero']],
                ['titulo' => $datos['titulo']]
            );

            foreach ($datos['preguntas'] as [$enunciado, $opciones, $correcta]) {
                // Si ya existe (por ejecutar el seeder dos veces), no se duplica
                if ($tema->preguntas()->where('enunciado', $enunciado)->exists()) {
                    continue;
                }

                $pregunta = $tema->preguntas()->create(['enunciado' => $enunciado]);

                foreach ($opciones as $i => $texto) {
                    $pregunta->opciones()->create([
                        'texto' => $texto,
                        'es_correcta' => $i === $correcta,
                    ]);
                }
            }
        }
    }
}