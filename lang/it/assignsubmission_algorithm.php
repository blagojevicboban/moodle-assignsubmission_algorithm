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
 * Italian strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Solo l\'output dopo l\'ultimo input';
$string['afterinput_help'] = 'Se selezionato, il testo scritto dall\'algoritmo prima di leggere l\'ultimo input (come una richiesta all\'utente) non viene confrontato.';
$string['algorithm'] = 'Diagramma di flusso algoritmo';
$string['blockssummary'] = '{$a} blocchi';
$string['cachedef_results'] = 'Risultati dei test degli algoritmi consegnati';
$string['default'] = 'Abilitato per impostazione predefinita';
$string['default_help'] = 'Se impostato, questo metodo di consegna sarà abilitato per default in tutti i nuovi compiti.';
$string['enabled'] = 'Diagramma di flusso algoritmo';
$string['enabled_help'] = 'Se abilitato, gli studenti possono disegnare ed eseguire un diagramma di flusso direttamente come consegna del compito.';
$string['errortests'] = 'I test non sono scritti correttamente: ogni test richiede gli input, una riga === e l\'output atteso, con una riga --- tra i test; input e output possono essere al massimo di 4 KB.';
$string['errortoomanytests'] = 'Ci sono più di 10 test.';
$string['hidetools'] = 'Nascondi codice generato e strumenti file';
$string['hidetools_help'] = 'Gli studenti non vedono il codice generato né l\'import/export .fprg mentre disegnano la consegna.';
$string['numbers'] = 'Confronta solo i numeri';
$string['numbers_help'] = 'Se selezionato, vengono confrontati solo i numeri nell\'output, ignorando le parole circostanti.';
$string['pluginname'] = 'Diagramma di flusso algoritmo';
$string['privacy:metadata:algorithmpurpose'] = 'Il diagramma di flusso dell\'algoritmo consegnato dallo studente.';
$string['privacy:metadata:assignmentid'] = 'ID del compito.';
$string['privacy:metadata:blockcountpurpose'] = 'Numero di blocchi nel diagramma di flusso consegnato.';
$string['privacy:metadata:submissionpurpose'] = 'ID consegna che collega le consegne dell\'utente.';
$string['privacy:metadata:tablepurpose'] = 'Memorizza il diagramma di flusso dell\'algoritmo consegnato per ogni tentativo del compito.';
$string['showtests'] = 'Gli studenti vedono i test';
$string['showtests_help'] = 'Se selezionato, gli studenti vedono input e output attesi sotto l\'editor e possono eseguire i test prima di consegnare.';
$string['suggestedgrade'] = 'Voto suggerito: {$a->grade} su {$a->max}. Non viene salvato; inserisci tu il voto.';
$string['template'] = 'Diagramma di flusso iniziale (opzionale)';
$string['template_help'] = 'Diagramma iniziale opzionale fornito agli studenti all\'inizio della consegna. Puoi bloccare i blocchi che gli studenti non devono modificare.';
$string['testdetail'] = 'Input: {$a->inputs}
Atteso: {$a->expected}
Ottenuto: {$a->actual}';
$string['testfailed'] = 'Test {$a}: fallito';
$string['testpassed'] = 'Test {$a}: superato';
$string['tests'] = 'Test';
$string['tests_help'] = 'I test vengono eseguiti sull\'algoritmo dello studente e suggeriscono un voto. Scrivi gli input (uno per riga), poi una riga ===, poi l\'output atteso. Inserisci una riga --- tra i test, fino a 10 test. Il docente vede il risultato di ogni test accanto alla consegna; il voto non viene mai inserito automaticamente.';
$string['testsneedqtype'] = 'Per testare le consegne, installa il tipo di domanda Algorithm (qtype_algorithm): i test usano il suo interprete.';
$string['testssummary'] = 'Test superati: {$a->passed} su {$a->total}';
