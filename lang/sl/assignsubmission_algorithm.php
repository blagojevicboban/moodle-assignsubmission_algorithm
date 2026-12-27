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
 * Slovenian strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Samo izhod po zadnjem vhodu';
$string['afterinput_help'] = 'Če je označeno, se besedilo, ki ga algoritem izpiše pred branjem zadnjega vhoda (npr. poziv uporabniku), ne primerja.';
$string['algorithm'] = 'Diagram poteka algoritma';
$string['blockssummary'] = '{$a} blokov';
$string['cachedef_results'] = 'Rezultati testov oddanih algoritmov';
$string['default'] = 'Privzeto omogočeno';
$string['default_help'] = 'Če je nastavljeno, bo ta način oddaje privzeto omogočen za vse nove naloge.';
$string['enabled'] = 'Diagram poteka algoritma';
$string['enabled_help'] = 'Če je omogočeno, lahko učenci neposredno rišejo in zaganjajo diagram poteka algoritma kot oddajo naloge.';
$string['errortests'] = 'Testi niso pravilno napisani: vsak test potrebuje vhode, vrstico === in pričakovani izhod, z vrstico --- med testi; vhodi in izhod so lahko veliki največ 4 KB.';
$string['errortoomanytests'] = 'Testov je več kot 10.';
$string['hidetools'] = 'Skrij generirano kodo in orodja za datoteke';
$string['hidetools_help'] = 'Učenci med risanjem oddaje ne vidijo generirane kode ter uvoza/izvoza datotek .fprg.';
$string['numbers'] = 'Primerjaj samo števila';
$string['numbers_help'] = 'Če je označeno, se primerjajo samo števila v izhodu, zato besede okoli njih niso pomembne.';
$string['pluginname'] = 'Diagram poteka algoritma';
$string['privacy:metadata:algorithmpurpose'] = 'Diagram poteka algoritma, ki ga je oddal učenec.';
$string['privacy:metadata:assignmentid'] = 'ID naloge.';
$string['privacy:metadata:blockcountpurpose'] = 'Število blokov v oddanem diagramu poteka.';
$string['privacy:metadata:submissionpurpose'] = 'ID oddaje, ki povezuje oddaje uporabnika.';
$string['privacy:metadata:tablepurpose'] = 'Shranjuje diagram poteka algoritma, oddan za vsak poskus naloge.';
$string['showtests'] = 'Učenci vidijo teste';
$string['showtests_help'] = 'Če je označeno, učenci vidijo vhode in pričakovane izhode pod urejevalnikom ter lahko zaženejo teste pred oddajo.';
$string['suggestedgrade'] = 'Predlagana ocena: {$a->grade} od {$a->max}. Ni shranjena; vnesite oceno sami.';
$string['template'] = 'Začetni diagram poteka (izbirno)';
$string['template_help'] = 'Izbirni začetni diagram, ki ga učenci dobijo ob začetku oddaje. Bloke, ki jih učenci ne smejo spreminjati, lahko zaklenete.';
$string['testdetail'] = 'Vhodi: {$a->inputs}
Pričakovano: {$a->expected}
Dobljeno: {$a->actual}';
$string['testfailed'] = 'Test {$a}: neuspešen';
$string['testpassed'] = 'Test {$a}: uspešen';
$string['tests'] = 'Testi';
$string['tests_help'] = 'Testi se zaženejo nad učenčevim algoritmom in predlagajo oceno. Zapišite vhode (po enega na vrstico), nato vrstico === in pričakovani izhod. Med teste vstavite vrstico ---, največ 10 testov. Učitelj vidi rezultat vsakega testa ob oddaji; ocena se nikoli ne vpiše samodejno.';
$string['testsneedqtype'] = 'Za testiranje oddaj namestite tip vprašanja Algorithm (qtype_algorithm): testi uporabljajo njegov tolmač.';
$string['testssummary'] = 'Opravljeni testi: {$a->passed} od {$a->total}';
