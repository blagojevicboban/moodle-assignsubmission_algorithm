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
 * Portuguese strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Apenas a saída após a última entrada';
$string['afterinput_help'] = 'Se marcado, o texto que o algoritmo escreve antes de ler a última entrada (como uma pergunta ao usuário) não é comparado.';
$string['algorithm'] = 'Fluxograma de algoritmo';
$string['blockssummary'] = '{$a} blocos';
$string['cachedef_results'] = 'Resultados dos testes de algoritmos enviados';
$string['default'] = 'Ativado por padrão';
$string['default_help'] = 'Se ativado, este método de envio ficará habilitado por padrão para todas as novas tarefas.';
$string['enabled'] = 'Fluxograma de algoritmo';
$string['enabled_help'] = 'Se ativado, os alunos podem desenhar e executar um fluxograma diretamente como envio da tarefa.';
$string['errortests'] = 'Os testes não estão escritos corretamente: cada teste precisa de entradas, uma linha === e a saída esperada, com uma linha --- entre os testes; entradas e saída têm no máximo 4 KB.';
$string['errortoomanytests'] = 'Há mais de 10 testes.';
$string['hidetools'] = 'Ocultar código gerado e ferramentas de arquivo';
$string['hidetools_help'] = 'Os alunos não veem o código gerado nem a importação/exportação de .fprg enquanto desenham o envio.';
$string['numbers'] = 'Comparar apenas os números';
$string['numbers_help'] = 'Se marcado, apenas os números da saída são comparados, então as palavras ao redor não importam.';
$string['pluginname'] = 'Fluxograma de algoritmo';
$string['privacy:metadata:algorithmpurpose'] = 'O fluxograma de algoritmo enviado pelo aluno.';
$string['privacy:metadata:assignmentid'] = 'ID da tarefa.';
$string['privacy:metadata:blockcountpurpose'] = 'Número de blocos no fluxograma enviado.';
$string['privacy:metadata:submissionpurpose'] = 'O ID de envio que vincula os envios do usuário.';
$string['privacy:metadata:tablepurpose'] = 'Armazena o fluxograma de algoritmo enviado para cada tentativa de tarefa.';
$string['showtests'] = 'Os alunos veem os testes';
$string['showtests_help'] = 'Se marcado, os alunos veem as entradas e saídas esperadas abaixo do editor e podem executar os testes antes de enviar.';
$string['suggestedgrade'] = 'Nota sugerida: {$a->grade} de {$a->max}. Ela não é salva; insira a nota manualmente.';
$string['template'] = 'Fluxograma inicial (opcional)';
$string['template_help'] = 'Diagrama inicial opcional fornecido aos alunos ao iniciar o envio. Você pode bloquear os blocos que os alunos não devem alterar.';
$string['testdetail'] = 'Entradas: {$a->inputs}
Esperado: {$a->expected}
Obtido: {$a->actual}';
$string['testfailed'] = 'Teste {$a}: falhou';
$string['testpassed'] = 'Teste {$a}: passou';
$string['tests'] = 'Testes';
$string['tests_help'] = 'Os testes executam o algoritmo do aluno e sugerem uma nota. Escreva as entradas (uma por linha), depois uma linha === e a saída esperada. Coloque uma linha --- entre os testes, até 10 testes. O professor vê o resultado de cada teste com o envio; a nota nunca é registrada automaticamente.';
$string['testsneedqtype'] = 'Para testar envios, instale o tipo de questão Algorithm (qtype_algorithm): os testes usam o interpretador dele.';
$string['testssummary'] = 'Testes aprovados: {$a->passed} de {$a->total}';
