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
 * Serbian (Latin) strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Samo ispis posle poslednjeg unosa';
$string['afterinput_help'] = 'Ako je uključeno, tekst koji algoritam ispiše pre poslednjeg unosa, na primer pitanje korisniku, ne poredi se.';
$string['algorithm'] = 'Dijagram toka algoritma';
$string['blockssummary'] = '{$a} blokova';
$string['cachedef_results'] = 'Rezultati testova predatih algoritama';
$string['default'] = 'Uključeno podrazumevano';
$string['default_help'] = 'Ako je uključeno, ovaj tip predaje biće podrazumevano aktivan za sve nove zadatke.';
$string['enabled'] = 'Dijagram toka algoritma';
$string['enabled_help'] = 'Ako je uključeno, učenici mogu da nacrtaju i pokrenu dijagram toka algoritma direktno kao predaju zadatka.';
$string['errortests'] = 'Testovi nisu ispravno napisani: svaki test ima ulaze, red ===, pa očekivani ispis, a između testova je red ---; ulazi i ispis imaju najviše 4 KB.';
$string['errortoomanytests'] = 'Ima više od 10 testova.';
$string['hidetools'] = 'Sakrij generisani kod i alate za datoteke';
$string['hidetools_help'] = 'Učenici ne vide generisani kod niti uvoz/izvoz .fprg datoteka dok crtaju rešenje.';
$string['numbers'] = 'Poredi samo brojeve';
$string['numbers_help'] = 'Ako je uključeno, porede se samo brojevi iz ispisa, pa reči oko njih nisu važne.';
$string['pluginname'] = 'Dijagram toka algoritma';
$string['privacy:metadata:algorithmpurpose'] = 'Dijagram toka algoritma koji je učenik predao.';
$string['privacy:metadata:assignmentid'] = 'ID zadatka.';
$string['privacy:metadata:blockcountpurpose'] = 'Broj blokova u predatom dijagramu toka.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje zapis sa korisnikom.';
$string['privacy:metadata:tablepurpose'] = 'Čuva dijagram toka algoritma predat za svaki pokušaj zadatka.';
$string['showtests'] = 'Učenici vide testove';
$string['showtests_help'] = 'Ako je uključeno, učenici ispod editora vide ulaze i očekivane ispise i mogu da pokrenu testove pre predaje.';
$string['suggestedgrade'] = 'Predlog ocene: {$a->grade} od {$a->max}. Nije upisan; ocenu unesite sami.';
$string['template'] = 'Početni dijagram toka (opciono)';
$string['template_help'] = 'Opcioni početni dijagram koji učenici dobijaju kada započnu predaju. Možete zaključati blokove koje učenici ne smeju menjati.';
$string['testdetail'] = 'Ulazi: {$a->inputs}
Očekivano: {$a->expected}
Dobijeno: {$a->actual}';
$string['testfailed'] = 'Test {$a}: nije prošao';
$string['testpassed'] = 'Test {$a}: prošao';
$string['tests'] = 'Testovi';
$string['tests_help'] = 'Testovi se pokreću na algoritmu učenika i predlažu ocenu. Napišite ulaze, jedan u redu, zatim red sa tri znaka jednakosti ===, pa očekivani ispis. Između testova stavite red sa tri crtice ---, najviše 10 testova. Nastavnik uz svaku predaju vidi rezultat svakog testa; ocena se nikad ne upisuje sama.';
$string['testsneedqtype'] = 'Za testiranje predaja instalirajte tip pitanja Algoritam (qtype_algorithm): testovi se izvršavaju njegovim interpreterom.';
$string['testssummary'] = 'Prošlo testova: {$a->passed} od {$a->total}';
