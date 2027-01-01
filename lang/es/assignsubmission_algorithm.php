<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Spanish strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Solo la salida tras la última entrada';
$string['afterinput_help'] = 'Si está marcado, no se compara el texto que el algoritmo escribe antes de leer su última entrada, como una pregunta al usuario.';
$string['algorithm'] = 'Diagrama de flujo de algoritmo';
$string['blockssummary'] = '{$a} bloques';
$string['cachedef_results'] = 'Resultados de pruebas de algoritmos entregados';
$string['default'] = 'Habilitado por defecto';
$string['default_help'] = 'Si se activa, este método de entrega estará habilitado por defecto para todas las tareas nuevas.';
$string['enabled'] = 'Diagrama de flujo de algoritmo';
$string['enabled_help'] = 'Si está habilitado, los estudiantes pueden dibujar y ejecutar un diagrama de flujo directamente como entrega de la tarea.';
$string['errortests'] = 'Las pruebas no están bien escritas: cada prueba necesita sus entradas, una línea === y la salida esperada, con una línea --- entre pruebas; las entradas y la salida tienen como máximo 4 KB.';
$string['errortoomanytests'] = 'Hay más de 10 pruebas.';
$string['hidetools'] = 'Ocultar código generado y herramientas de archivo';
$string['hidetools_help'] = 'Los estudiantes no ven el código generado ni la importación/exportación .fprg mientras dibujan su entrega.';
$string['numbers'] = 'Comparar solo los números';
$string['numbers_help'] = 'Si está marcado, solo se comparan los números de la salida, sin importar las palabras que los rodean.';
$string['pluginname'] = 'Diagrama de flujo de algoritmo';
$string['privacy:metadata:algorithmpurpose'] = 'El diagrama de flujo del algoritmo entregado por el estudiante.';
$string['privacy:metadata:assignmentid'] = 'ID de la tarea.';
$string['privacy:metadata:blockcountpurpose'] = 'Número de bloques en el diagrama de flujo entregado.';
$string['privacy:metadata:submissionpurpose'] = 'El ID de entrega que vincula las entregas del usuario.';
$string['privacy:metadata:tablepurpose'] = 'Almacena el diagrama de flujo del algoritmo entregado en cada intento de tarea.';
$string['showtests'] = 'Los estudiantes ven las pruebas';
$string['showtests_help'] = 'Si está marcado, los estudiantes ven las entradas y salidas esperadas debajo del editor y pueden ejecutar las pruebas antes de entregar.';
$string['suggestedgrade'] = 'Calificación sugerida: {$a->grade} de {$a->max}. No se guarda; introdúzcala usted mismo.';
$string['template'] = 'Diagrama de flujo inicial (opcional)';
$string['template_help'] = 'Diagrama inicial opcional que reciben los estudiantes al comenzar su entrega. Puede bloquear los bloques que no deban modificar.';
$string['testdetail'] = 'Entradas: {$a->inputs}
Esperado: {$a->expected}
Obtenido: {$a->actual}';
$string['testfailed'] = 'Prueba {$a}: fallida';
$string['testpassed'] = 'Prueba {$a}: aprobada';
$string['tests'] = 'Pruebas';
$string['tests_help'] = 'Las pruebas se ejecutan sobre el algoritmo del estudiante y sugieren una calificación. Escriba las entradas (una por línea), luego una línea con === y después la salida esperada. Coloque una línea con --- entre pruebas, hasta 10 pruebas. El profesor ve el resultado de cada prueba junto a la entrega; la calificación nunca se guarda automáticamente.';
$string['testsneedqtype'] = 'Para probar entregas, instale el tipo de pregunta Algorithm (qtype_algorithm): las pruebas se ejecutan con su intérprete.';
$string['testssummary'] = 'Pruebas aprobadas: {$a->passed} de {$a->total}';
