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
 * Czech strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Pouze výstup po posledním vstupu';
$string['afterinput_help'] = 'Je-li zaškrtnuto, text vypsaný algoritmem před načtením posledního vstupu (např. výzva uživateli) se neporovnává.';
$string['algorithm'] = 'Vývojový diagram algoritmu';
$string['blockssummary'] = '{$a} bloků';
$string['cachedef_results'] = 'Výsledky testů odevzdaných algoritmů';
$string['default'] = 'Ve výchozím nastavení povoleno';
$string['default_help'] = 'Je-li nastaveno, tento způsob odevzdání bude výchozím pro všechny nové úkoly.';
$string['enabled'] = 'Vývojový diagram algoritmu';
$string['enabled_help'] = 'Je-li povoleno, studenti mohou přímo kreslit a spouštět vývojový diagram algoritmu jako odevzdání úkolu.';
$string['errortests'] = 'Testy nejsou zapsány správně: každý test potřebuje vstupy, řádek === a očekávaný výstup, s řádkem --- mezi testy; vstupy i výstup mají nejvýše 4 KB.';
$string['errortoomanytests'] = 'Je více než 10 testů.';
$string['hidetools'] = 'Skrýt generovaný kód a nástroje pro soubory';
$string['hidetools_help'] = 'Studenti při kreslení odevzdání nevidí generovaný kód ani import/export souborů .fprg.';
$string['numbers'] = 'Porovnávat pouze čísla';
$string['numbers_help'] = 'Je-li zaškrtnuto, porovnávají se pouze čísla ve výstupu, takže okolní slova nerozhodují.';
$string['pluginname'] = 'Vývojový diagram algoritmu';
$string['privacy:metadata:algorithmpurpose'] = 'Vývojový diagram algoritmu odevzdaný studentem.';
$string['privacy:metadata:assignmentid'] = 'ID úkolu.';
$string['privacy:metadata:blockcountpurpose'] = 'Počet bloků v odevzdaném vývojovém diagramu.';
$string['privacy:metadata:submissionpurpose'] = 'ID odevzdání propojující odevzdání uživatele.';
$string['privacy:metadata:tablepurpose'] = 'Ukládá vývojový diagram algoritmu odevzdaný pro každý pokus úkolu.';
$string['showtests'] = 'Studenti vidí testy';
$string['showtests_help'] = 'Je-li zaškrtnuto, studenti vidí vstupy a očekávané výstupy pod editorem a mohou testy spustit před odevzdáním.';
$string['suggestedgrade'] = 'Navrhovaná známka: {$a->grade} z {$a->max}. Není uložena; zadejte známku ručně.';
$string['template'] = 'Výchozí vývojový diagram (volitelné)';
$string['template_help'] = 'Volitelný počáteční diagram, který studenti dostanou na začátku odevzdání. Můžete zamknout bloky, které studenti nemají měnit.';
$string['testdetail'] = 'Vstupy: {$a->inputs}
Očekáváno: {$a->expected}
Získáno: {$a->actual}';
$string['testfailed'] = 'Test {$a}: neprošel';
$string['testpassed'] = 'Test {$a}: prošel';
$string['tests'] = 'Testy';
$string['tests_help'] = 'Testy se spustí nad algoritmem studenta a navrhnou známku. Zapište vstupy (jeden na řádek), poté řádek se třemi rovnítky === a očekávaný výstup. Mezi testy vložte řádek se třemi pomlčkami ---, nejvýše 10 testů. Učitel vidí výsledek každého testu u odevzdání; známka se nikdy neukládá automaticky.';
$string['testsneedqtype'] = 'Pro testování odevzdání nainstalujte typ otázky Algorithm (qtype_algorithm): testy používají jeho interpret.';
$string['testssummary'] = 'Úspěšné testy: {$a->passed} z {$a->total}';
