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
 * Croatian strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Samo ispis nakon posljednjeg unosa';
$string['afterinput_help'] = 'Ako je označeno, tekst koji algoritam ispiše prije čitanja posljednjeg unosa (npr. pitanje korisniku) ne uspoređuje se.';
$string['algorithm'] = 'Dijagram toka algoritma';
$string['blockssummary'] = '{$a} blokova';
$string['cachedef_results'] = 'Rezultati testova predanih algoritama';
$string['default'] = 'Zadano omogućeno';
$string['default_help'] = 'Ako je uključeno, ovaj način predaje bit će zadano omogućen za sve nove zadaće.';
$string['enabled'] = 'Dijagram toka algoritma';
$string['enabled_help'] = 'Ako je omogućeno, učenici mogu crtati i pokretati dijagram toka algoritma izravno kao predaju zadaće.';
$string['errortests'] = 'Testovi nisu ispravno napisani: svaki test treba ulaze, redak === i očekivani izlaz, s retkom --- između testova; ulazi i izlaz imaju najviše 4 KB.';
$string['errortoomanytests'] = 'Ima više od 10 testova.';
$string['hidetools'] = 'Sakrij generirani kod i alate za datoteke';
$string['hidetools_help'] = 'Učenici ne vide generirani kod ni uvoz/izvoz .fprg datoteka dok crtaju predaju.';
$string['numbers'] = 'Uspoređuj samo brojeve';
$string['numbers_help'] = 'Ako je označeno, uspoređuju se samo brojevi u izlazu, pa riječi oko njih nisu važne.';
$string['pluginname'] = 'Dijagram toka algoritma';
$string['privacy:metadata:algorithmpurpose'] = 'Dijagram toka algoritma koji je učenik predao.';
$string['privacy:metadata:assignmentid'] = 'ID zadaće.';
$string['privacy:metadata:blockcountpurpose'] = 'Broj blokova u predanom dijagramu toka.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje predaje korisnika.';
$string['privacy:metadata:tablepurpose'] = 'Pohranjuje dijagram toka algoritma predan za svaki pokušaj zadaće.';
$string['showtests'] = 'Učenici vide testove';
$string['showtests_help'] = 'Ako je označeno, učenici vide ulaze i očekivane izlaze ispod uređivača i mogu pokrenuti testove prije predaje.';
$string['suggestedgrade'] = 'Predložena ocjena: {$a->grade} od {$a->max}. Nije spremljena; unesite ocjenu sami.';
$string['template'] = 'Početni dijagram toka (neobavezno)';
$string['template_help'] = 'Neobavezni početni dijagram koji učenici dobivaju kad započnu predaju. Možete zaključati blokove koje učenici ne smiju mijenjati.';
$string['testdetail'] = 'Ulazi: {$a->inputs}
Očekivano: {$a->expected}
Dobiveno: {$a->actual}';
$string['testfailed'] = 'Test {$a}: nije prošao';
$string['testpassed'] = 'Test {$a}: prošao';
$string['tests'] = 'Testovi';
$string['tests_help'] = 'Testovi se pokreću nad algoritmom učenika i predlažu ocjenu. Napišite ulaze, po jedan u retku, zatim redak s tri znaka jednakosti ===, pa očekivani izlaz. Između testova stavite redak s tri crtice ---, najviše 10 testova. Nastavnik vidi rezultat svakog testa uz predaju; ocjena se nikad ne upisuje automatski.';
$string['testsneedqtype'] = 'Za testiranje predaja instalirajte vrstu pitanja Algorithm (qtype_algorithm): testovi koriste njegov interpreter.';
$string['testssummary'] = 'Prošlo testova: {$a->passed} od {$a->total}';
