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
 * Polish strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Tylko wyjście po ostatnim wejściu';
$string['afterinput_help'] = 'Jeśli zaznaczone, tekst wypisany przez algorytm przed wczytaniem ostatniej danej wejściowej (np. komunikat dla użytkownika) nie jest porównywany.';
$string['algorithm'] = 'Schemat blokowy algorytmu';
$string['blockssummary'] = '{$a} bloków';
$string['cachedef_results'] = 'Wyniki testów przesłanych algorytmów';
$string['default'] = 'Domyślnie włączone';
$string['default_help'] = 'Jeśli zaznaczone, ta metoda oddawania pracy będzie domyślnie włączona dla wszystkich nowych zadań.';
$string['enabled'] = 'Schemat blokowy algorytmu';
$string['enabled_help'] = 'Jeśli włączone, uczniowie mogą rysować i uruchamiać schemat blokowy bezpośrednio jako rozwiązanie zadania.';
$string['errortests'] = 'Testy nie są poprawnie zapisane: każdy test wymaga danych wejściowych, linii === oraz oczekiwanego wyjścia, z linią --- między testami; wejście i wyjście mogą mieć maksymalnie 4 KB.';
$string['errortoomanytests'] = 'Jest więcej niż 10 testów.';
$string['hidetools'] = 'Ukryj wygenerowany kod i narzędzia plików';
$string['hidetools_help'] = 'Uczniowie nie widzą wygenerowanego kodu ani importu/eksportu .fprg podczas rysowania rozwiązania.';
$string['numbers'] = 'Porównuj tylko liczby';
$string['numbers_help'] = 'Jeśli zaznaczone, porównywane są wyłącznie liczby z wyjścia, więc otaczające je słowa nie mają znaczenia.';
$string['pluginname'] = 'Schemat blokowy algorytmu';
$string['privacy:metadata:algorithmpurpose'] = 'Schemat blokowy algorytmu przesłany przez ucznia.';
$string['privacy:metadata:assignmentid'] = 'Identyfikator zadania.';
$string['privacy:metadata:blockcountpurpose'] = 'Liczba bloków w przesłanym schemacie blokowym.';
$string['privacy:metadata:submissionpurpose'] = 'Identyfikator przesłania łączący przesłania użytkownika.';
$string['privacy:metadata:tablepurpose'] = 'Przechowuje schemat blokowy algorytmu przesłany dla każdej próby zadania.';
$string['showtests'] = 'Uczniowie widzą testy';
$string['showtests_help'] = 'Jeśli zaznaczone, uczniowie widzą dane wejściowe i oczekiwane wyjścia pod edytorem i mogą uruchomić testy przed wysłaniem pracy.';
$string['suggestedgrade'] = 'Sugerowana ocena: {$a->grade} z {$a->max}. Nie jest zapisywana; wpisz ocenę samodzielnie.';
$string['template'] = 'Schemat początkowy (opcjonalnie)';
$string['template_help'] = 'Opcjonalny schemat początkowy przekazywany uczniom na starcie pracy. Możesz zablokować bloki, których uczniowie nie powinni zmieniać.';
$string['testdetail'] = 'Wejście: {$a->inputs}
Oczekiwane: {$a->expected}
Otrzymane: {$a->actual}';
$string['testfailed'] = 'Test {$a}: niezaliczony';
$string['testpassed'] = 'Test {$a}: zaliczony';
$string['tests'] = 'Testy';
$string['tests_help'] = 'Testy uruchamiają algorytm ucznia i sugerują ocenę. Wpisz dane wejściowe (po jednej w wierszu), następnie linię ===, a potem oczekiwane wyjście. Rozdziel testy linią ---, maksymalnie 10 testów. Nauczyciel widzi wynik każdego testu przy pracy; ocena nigdy nie jest wpisywana automatycznie.';
$string['testsneedqtype'] = 'Aby testować przesłane prace, zainstaluj typ pytania Algorithm (qtype_algorithm): testy korzystają z jego interpretera.';
$string['testssummary'] = 'Zaliczone testy: {$a->passed} z {$a->total}';
