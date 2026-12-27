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
 * German strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Nur Ausgabe nach der letzten Eingabe';
$string['afterinput_help'] = 'Wenn aktiviert, wird Text, den der Algorithmus vor dem Lesen der letzten Eingabe ausgibt (z. B. eine Eingabeaufforderung), nicht verglichen.';
$string['algorithm'] = 'Algorithmus-Flussdiagramm';
$string['blockssummary'] = '{$a} Blöcke';
$string['cachedef_results'] = 'Testergebnisse eingereichter Algorithmen';
$string['default'] = 'Standardmäßig aktiviert';
$string['default_help'] = 'Wenn aktiviert, ist diese Abgabemethode standardmäßig für alle neuen Aufgaben aktiviert.';
$string['enabled'] = 'Algorithmus-Flussdiagramm';
$string['enabled_help'] = 'Wenn aktiviert, können Lernende direkt ein Algorithmus-Flussdiagramm zeichnen und ausführen und als Aufgabenabgabe einreichen.';
$string['errortests'] = 'Die Tests sind nicht korrekt formatiert: Jeder Test benötigt Eingaben, eine Zeile === und die erwartete Ausgabe, getrennt durch --- zwischen Tests; Eingaben und Ausgabe dürfen jeweils höchstens 4 KB groß sein.';
$string['errortoomanytests'] = 'Es sind mehr als 10 Tests vorhanden.';
$string['hidetools'] = 'Generierten Code und Dateiwerkzeuge ausblenden';
$string['hidetools_help'] = 'Lernende sehen beim Zeichnen ihrer Abgabe weder den generierten Code noch den .fprg-Import/-Export.';
$string['numbers'] = 'Nur Zahlen vergleichen';
$string['numbers_help'] = 'Wenn aktiviert, werden nur die Zahlen in der Ausgabe verglichen; umgebender Text spielt keine Rolle.';
$string['pluginname'] = 'Algorithmus-Flussdiagramm';
$string['privacy:metadata:algorithmpurpose'] = 'Das von der lernenden Person eingereichte Algorithmus-Flussdiagramm.';
$string['privacy:metadata:assignmentid'] = 'Aufgaben-ID.';
$string['privacy:metadata:blockcountpurpose'] = 'Anzahl der Blöcke im eingereichten Flussdiagramm.';
$string['privacy:metadata:submissionpurpose'] = 'Die Abgabe-ID, die Abgaben mit dem Nutzer verknüpft.';
$string['privacy:metadata:tablepurpose'] = 'Speichert das für jeden Aufgabenversuch eingereichte Algorithmus-Flussdiagramm.';
$string['showtests'] = 'Lernende sehen die Tests';
$string['showtests_help'] = 'Wenn aktiviert, sehen Lernende die Eingaben und erwarteten Ausgaben unter dem Editor und können die Tests vor der Abgabe ausführen.';
$string['suggestedgrade'] = 'Bewertungsvorschlag: {$a->grade} von {$a->max}. Wird nicht gespeichert; geben Sie die Bewertung selbst ein.';
$string['template'] = 'Start-Flussdiagramm (optional)';
$string['template_help'] = 'Optionales Startdiagramm, das Lernende zu Beginn ihrer Abgabe erhalten. Sie können Blöcke sperren, die nicht verändert werden dürfen.';
$string['testdetail'] = 'Eingaben: {$a->inputs}
Erwartet: {$a->expected}
Erhalten: {$a->actual}';
$string['testfailed'] = 'Test {$a}: fehlgeschlagen';
$string['testpassed'] = 'Test {$a}: bestanden';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Tests werden für den Algorithmus einer lernenden Person ausgeführt und schlagen eine Bewertung vor. Schreiben Sie die Eingaben (eine pro Zeile), dann eine Zeile mit === und die erwartete Ausgabe. Trennen Sie Tests mit --- (höchstens 10 Tests). Lehrkräfte sehen jedes Testergebnis bei der Abgabe; die Bewertung wird nie automatisch eingetragen.';
$string['testsneedqtype'] = 'Um Abgaben zu testen, installieren Sie den Fragetyp Algorithm (qtype_algorithm): Die Tests verwenden dessen Interpreter.';
$string['testssummary'] = 'Bestandene Tests: {$a->passed} von {$a->total}';
