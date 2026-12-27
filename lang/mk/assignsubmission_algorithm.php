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
 * Macedonian strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Само излезот по последниот влез';
$string['afterinput_help'] = 'Ако е означено, текстот што алгоритмот го печати пред читањето на последниот влез (на пр. прашање до корисникот) не се споредува.';
$string['algorithm'] = 'Блок-дијаграм на алгоритам';
$string['blockssummary'] = '{$a} блокови';
$string['cachedef_results'] = 'Резултати од тестовите на предадените алгоритми';
$string['default'] = 'Стандардно овозможено';
$string['default_help'] = 'Ако е вклучено, овој начин на предавање ќе биде стандардно овозможен за сите нови задачи.';
$string['enabled'] = 'Блок-дијаграм на алгоритам';
$string['enabled_help'] = 'Ако е овозможено, учениците можат директно да цртаат и извршуваат блок-дијаграм како предавање на задача.';
$string['errortests'] = 'Тестовите не се правилно напишани: секој тест бара влезови, ред === и очекуван излез, со ред --- меѓу тестовите; влезовите и излезот се најмногу 4 KB.';
$string['errortoomanytests'] = 'Има повеќе од 10 тестови.';
$string['hidetools'] = 'Сокриј генериран код и алатки за датотеки';
$string['hidetools_help'] = 'Учениците не гледаат генериран код ниту увоз/извоз на .fprg додека го цртаат решението.';
$string['numbers'] = 'Споредувај само броеви';
$string['numbers_help'] = 'Ако е означено, се споредуваат само броевите во излезот, па зборовите околу нив не се важни.';
$string['pluginname'] = 'Блок-дијаграм на алгоритам';
$string['privacy:metadata:algorithmpurpose'] = 'Блок-дијаграмот на алгоритмот предаден од ученикот.';
$string['privacy:metadata:assignmentid'] = 'ID на задачата.';
$string['privacy:metadata:blockcountpurpose'] = 'Број на блокови во предадениот блок-дијаграм.';
$string['privacy:metadata:submissionpurpose'] = 'ID на предавањето што ги поврзува предавањата на корисникот.';
$string['privacy:metadata:tablepurpose'] = 'Го чува блок-дијаграмот предаден за секој обид на задачата.';
$string['showtests'] = 'Учениците ги гледаат тестовите';
$string['showtests_help'] = 'Ако е означено, учениците ги гледаат влезовите и очекуваните излези под уредувачот и можат да ги пуштат тестовите пред предавање.';
$string['suggestedgrade'] = 'Предложена оценка: {$a->grade} од {$a->max}. Не е зачувана; внесете ја оценката сами.';
$string['template'] = 'Почетен блок-дијаграм (опционално)';
$string['template_help'] = 'Опционален почетен дијаграм што учениците го добиваат кога започнуваат предавање. Можете да заклучите блокови што не смеат да ги менуваат.';
$string['testdetail'] = 'Влезови: {$a->inputs}
Очекувано: {$a->expected}
Добиено: {$a->actual}';
$string['testfailed'] = 'Тест {$a}: неуспешен';
$string['testpassed'] = 'Тест {$a}: успешен';
$string['tests'] = 'Тестови';
$string['tests_help'] = 'Тестовите се извршуваат врз алгоритмот на ученикот и предлагаат оценка. Напишете влезови (по еден во ред), потоа ред ===, па очекуван излез. Ставете ред --- меѓу тестовите, најмногу 10 тестови. Наставникот го гледа резултатот од секој тест; оценката никогаш не се внесува автоматски.';
$string['testsneedqtype'] = 'За тестирање на предавањата инсталирајте го типот на прашање Algorithm (qtype_algorithm): тестовите го користат неговиот интерпретер.';
$string['testssummary'] = 'Поминати тестови: {$a->passed} од {$a->total}';
