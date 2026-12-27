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
 * Serbian (Cyrillic) strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Само испис после последњег уноса';
$string['afterinput_help'] = 'Ако је укључено, текст који алгоритам испише пре последњег уноса, на пример питање кориснику, не пореди се.';
$string['algorithm'] = 'Дијаграм тока алгоритма';
$string['blockssummary'] = '{$a} блокова';
$string['cachedef_results'] = 'Резултати тестова предатих алгоритама';
$string['default'] = 'Укључено подразумевано';
$string['default_help'] = 'Ако је укључено, овај тип предаје биће подразумевано активан за све нове задатке.';
$string['enabled'] = 'Дијаграм тока алгоритма';
$string['enabled_help'] = 'Ако је укључено, ученици могу да нацртају и покрену дијаграм тока алгоритма директно као предају задатка.';
$string['errortests'] = 'Тестови нису исправно написани: сваки тест има улазе, ред ===, па очекивани испис, а између тестова је ред ---; улази и испис имају највише 4 KB.';
$string['errortoomanytests'] = 'Има више од 10 тестова.';
$string['hidetools'] = 'Сакриј генерисани код и алате за датотеке';
$string['hidetools_help'] = 'Ученици не виде генерисани код нити увоз/извоз .fprg датотека док цртају решење.';
$string['numbers'] = 'Пореди само бројеве';
$string['numbers_help'] = 'Ако је укључено, пореде се само бројеви из исписа, па речи око њих нису важне.';
$string['pluginname'] = 'Дијаграм тока алгоритма';
$string['privacy:metadata:algorithmpurpose'] = 'Дијаграм тока алгоритма који је ученик предао.';
$string['privacy:metadata:assignmentid'] = 'ID задатка.';
$string['privacy:metadata:blockcountpurpose'] = 'Број блокова у предатом дијаграму тока.';
$string['privacy:metadata:submissionpurpose'] = 'ID предаје који повезује запис са корисником.';
$string['privacy:metadata:tablepurpose'] = 'Чува дијаграм тока алгоритма предат за сваки покушај задатка.';
$string['showtests'] = 'Ученици виде тестове';
$string['showtests_help'] = 'Ако је укључено, ученици испод едитора виде улазе и очекиване исписе и могу да покрену тестове пре предаје.';
$string['suggestedgrade'] = 'Предлог оцене: {$a->grade} од {$a->max}. Није уписан; оцену унесите сами.';
$string['template'] = 'Почетни дијаграм тока (опционо)';
$string['template_help'] = 'Опциони почетни дијаграм који ученици добијају када започну предају. Можете закључати блокове које ученици не смеју мењати.';
$string['testdetail'] = 'Улази: {$a->inputs}
Очекивано: {$a->expected}
Добијено: {$a->actual}';
$string['testfailed'] = 'Тест {$a}: није прошао';
$string['testpassed'] = 'Тест {$a}: прошао';
$string['tests'] = 'Тестови';
$string['tests_help'] = 'Тестови се покрећу на алгоритму ученика и предлажу оцену. Напишите улазе, један у реду, затим ред са три знака једнакости ===, па очекивани испис. Између тестова ставите ред са три цртице ---, највише 10 тестова. Наставник уз сваку предају види резултат сваког теста; оцена се никад не уписује сама.';
$string['testsneedqtype'] = 'За тестирање предаја инсталирајте тип питања Алгоритам (qtype_algorithm): тестови се извршавају његовим интерпретером.';
$string['testssummary'] = 'Прошло тестова: {$a->passed} од {$a->total}';
