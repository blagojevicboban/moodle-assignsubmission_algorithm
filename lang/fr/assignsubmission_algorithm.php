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
 * French strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Uniquement la sortie après la dernière entrée';
$string['afterinput_help'] = 'Si coché, le texte écrit par l\'algorithme avant de lire sa dernière entrée (comme une question à l\'utilisateur) n\'est pas comparé.';
$string['algorithm'] = 'Organigramme d\'algorithme';
$string['blockssummary'] = '{$a} blocs';
$string['cachedef_results'] = 'Résultats des tests des algorithmes remis';
$string['default'] = 'Activé par défaut';
$string['default_help'] = 'Si activé, ce type de remise sera activé par défaut pour tous les nouveaux devoirs.';
$string['enabled'] = 'Organigramme d\'algorithme';
$string['enabled_help'] = 'Si activé, les élèves peuvent dessiner et exécuter un organigramme d\'algorithme directement comme remise de devoir.';
$string['errortests'] = 'Les tests ne sont pas correctement rédigés : chaque test nécessite ses entrées, une ligne === et la sortie attendue, avec une ligne --- entre les tests ; les entrées et la sortie font au plus 4 Ko.';
$string['errortoomanytests'] = 'Il y a plus de 10 tests.';
$string['hidetools'] = 'Masquer le code généré et les outils de fichier';
$string['hidetools_help'] = 'Les élèves ne voient ni le code généré ni l\'import/export .fprg pendant qu\'ils dessinent leur remise.';
$string['numbers'] = 'Comparer uniquement les nombres';
$string['numbers_help'] = 'Si coché, seuls les nombres de la sortie sont comparés, les mots autour n\'ont donc pas d\'importance.';
$string['pluginname'] = 'Organigramme d\'algorithme';
$string['privacy:metadata:algorithmpurpose'] = 'L\'organigramme d\'algorithme remis par l\'élève.';
$string['privacy:metadata:assignmentid'] = 'Identifiant du devoir.';
$string['privacy:metadata:blockcountpurpose'] = 'Nombre de blocs dans l\'organigramme remis.';
$string['privacy:metadata:submissionpurpose'] = 'L\'identifiant de remise qui relie les remises de l\'utilisateur.';
$string['privacy:metadata:tablepurpose'] = 'Stocke l\'organigramme d\'algorithme remis pour chaque tentative de devoir.';
$string['showtests'] = 'Les élèves voient les tests';
$string['showtests_help'] = 'Si coché, les élèves voient les entrées et les sorties attendues sous l\'éditeur et peuvent lancer les tests avant de remettre leur travail.';
$string['suggestedgrade'] = 'Note suggérée : {$a->grade} sur {$a->max}. Elle n\'est pas enregistrée ; saisissez la note vous-même.';
$string['template'] = 'Organigramme de départ (facultatif)';
$string['template_help'] = 'Diagramme initial facultatif fourni aux élèves lorsqu\'ils commencent leur remise. Vous pouvez verrouiller les blocs qu\'ils ne doivent pas modifier.';
$string['testdetail'] = 'Entrées : {$a->inputs}
Attendu : {$a->expected}
Obtenu : {$a->actual}';
$string['testfailed'] = 'Test {$a} : échec';
$string['testpassed'] = 'Test {$a} : réussi';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Les tests s\'exécutent sur l\'algorithme de l\'élève et suggèrent une note. Saisissez les entrées (une par ligne), puis une ligne ===, puis la sortie attendue. Séparez les tests par une ligne --- (jusqu\'à 10 tests). L\'enseignant voit le résultat de chaque test avec la remise ; la note n\'est jamais saisie automatiquement.';
$string['testsneedqtype'] = 'Pour tester les remises, installez le type de question Algorithm (qtype_algorithm) : les tests utilisent son interpréteur.';
$string['testssummary'] = 'Tests réussis : {$a->passed} sur {$a->total}';
