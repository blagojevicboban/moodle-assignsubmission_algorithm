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
 * Slovak strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Iba výstup po poslednom vstupe';
$string['afterinput_help'] = 'Ak je začiarknuté, text vypísaný algoritmom pred načítaním posledného vstupu (napr. otázka používateľovi) sa neporovnáva.';
$string['algorithm'] = 'Vývojový diagram algoritmu';
$string['blockssummary'] = '{$a} blokov';
$string['cachedef_results'] = 'Výsledky testov odovzdaných algoritmov';
$string['default'] = 'Predvolene povolené';
$string['default_help'] = 'Ak je nastavené, tento spôsob odovzdania bude predvolene povolený pre všetky nové zadania.';
$string['enabled'] = 'Vývojový diagram algoritmu';
$string['enabled_help'] = 'Ak je povolené, študenti môžu priamo kresliť a spúšťať vývojový diagram algoritmu ako odovzdanie zadania.';
$string['errortests'] = 'Testy nie sú napísané správne: každý test potrebuje vstupy, riadok === a očakávaný výstup, s riadkom --- medzi testami; vstupy a výstup majú najviac 4 KB.';
$string['errortoomanytests'] = 'Je viac ako 10 testov.';
$string['hidetools'] = 'Skryť generovaný kód a nástroje pre súbory';
$string['hidetools_help'] = 'Študenti pri kreslení odovzdania nevidia generovaný kód ani import/export súborov .fprg.';
$string['numbers'] = 'Porovnávať iba čísla';
$string['numbers_help'] = 'Ak je začiarknuté, porovnávajú sa iba čísla vo výstupe, takže okolité slová nezavážia.';
$string['pluginname'] = 'Vývojový diagram algoritmu';
$string['privacy:metadata:algorithmpurpose'] = 'Vývojový diagram algoritmu odovzdaný študentom.';
$string['privacy:metadata:assignmentid'] = 'ID zadania.';
$string['privacy:metadata:blockcountpurpose'] = 'Počet blokov v odovzdanom vývojovom diagrame.';
$string['privacy:metadata:submissionpurpose'] = 'ID odovzdania prepájajúce odovzdania používateľa.';
$string['privacy:metadata:tablepurpose'] = 'Ukladá vývojový diagram algoritmu odovzdaný pre každý pokus zadania.';
$string['showtests'] = 'Študenti vidia testy';
$string['showtests_help'] = 'Ak je začiarknuté, študenti vidia vstupy a očakávané výstupy pod editorom a môžu spustiť testy pred odovzdaním.';
$string['suggestedgrade'] = 'Navrhovaná známka: {$a->grade} z {$a->max}. Nie je uložená; zadajte známku sami.';
$string['template'] = 'Počiatočný vývojový diagram (voliteľné)';
$string['template_help'] = 'Voliteľný počiatočný diagram, ktorý študenti dostanú na začiatku odovzdania. Môžete zamknúť bloky, ktoré študenti nemajú meniť.';
$string['testdetail'] = 'Vstupy: {$a->inputs}
Očakávané: {$a->expected}
Získané: {$a->actual}';
$string['testfailed'] = 'Test {$a}: neprešiel';
$string['testpassed'] = 'Test {$a}: prešiel';
$string['tests'] = 'Testy';
$string['tests_help'] = 'Testy sa spustia nad algoritmom študenta a navrhnú známku. Zapíšte vstupy (jeden na riadok), potom riadok === a očakávaný výstup. Medzi testy vložte riadok ---, najviac 10 testov. Učiteľ vidí výsledok každého testu pri odovzdaní; známka sa nikdy nezapisuje automaticky.';
$string['testsneedqtype'] = 'Na testovanie odovzdaní nainštalujte typ otázky Algorithm (qtype_algorithm): testy používajú jeho interpreter.';
$string['testssummary'] = 'Úspešné testy: {$a->passed} z {$a->total}';
