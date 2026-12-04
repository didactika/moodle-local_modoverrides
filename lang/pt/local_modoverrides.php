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
 * Strings for component 'local_modoverrides', language 'pt'.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitydate:opened'] = 'Aberto:';
$string['activitydate:opens'] = 'Abertura:';
$string['activitynotsupported'] = 'Esta atividade não admite exceções.';
$string['addnewgroupoverride'] = 'Adicionar exceção de grupo';
$string['addnewuseroverride'] = 'Adicionar exceção de utilizador';
$string['allowpostingfrom'] = 'Permitir publicar a partir de';
$string['allowpostingfrom_help'] = 'Se ativado, a prorrogação aplica-se a partir desta data. Antes, o utilizador ou grupo segue a data de fecho do fórum.';
$string['cutoffbeforestart'] = 'A data de fecho deve ser posterior à data a partir da qual é permitido publicar.';
$string['cutoffdate'] = 'Data de fecho';
$string['cutoffdate_help'] = 'Se ativado, o utilizador ou grupo pode continuar a publicar após a data de fecho do fórum até esta data. Se desativado, pode continuar a publicar sem limite.';
$string['duebeforestart'] = 'A data limite para publicar não pode ser anterior à data a partir da qual é permitido publicar.';
$string['duedate'] = 'Data limite para publicar';
$string['duedate_help'] = 'Se ativado, o utilizador ou grupo vê esta data limite para publicar em vez da do fórum. Tal como com a do fórum, é possível continuar a publicar depois: para o impedir, use a data de fecho. Se desativado, não tem data limite para publicar.';
$string['editoverride'] = 'Editar exceção';
$string['eventoverridecreated'] = 'Exceção de atividade criada';
$string['eventoverridedeleted'] = 'Exceção de atividade eliminada';
$string['eventoverrideupdated'] = 'Exceção de atividade atualizada';
$string['extendedroledescription'] = 'Atribuído automaticamente pelas exceções de atividade enquanto um utilizador pode agir fora das datas da atividade, como publicar após a data de fecho do fórum. Não pode ser atribuído manualmente.';
$string['extendedrolename'] = 'Datas da atividade prolongadas';
$string['groupoverrides'] = 'Exceções de grupo';
$string['groupsnone'] = 'Não existem grupos a que tenha acesso.';
$string['inactiveoverridehelp'] = '* Este utilizador não pode participar nesta atividade ou não é afetado pelas exceções, pelo que a exceção não tem efeito.';
$string['ineffectivedate'] = '{$a->setting}: {$a->message}';
$string['ineffectiveend'] = 'Uma exceção só pode alargar as datas da atividade, nunca restringi-las. Este fim é anterior ao da atividade, ou a atividade não tem, pelo que o utilizador pode continuar até ao fim da atividade.';
$string['ineffectivepostingfrom'] = 'Uma exceção só pode alargar as datas do fórum, nunca restringi-las. Todos podem publicar até à data de fecho do fórum, pelo que um início de publicação anterior a ela não tem efeito, nem num fórum sem data de fecho.';
$string['ineffectivestart'] = 'Uma exceção só pode alargar as datas da atividade, nunca restringi-las. Este início é posterior ao da atividade, ou a atividade não tem, pelo que não impede o utilizador de participar antes dele.';
$string['invalidoverrideid'] = 'Id de exceção inválido';
$string['invalidtimelimit'] = 'O limite de tempo não pode ser negativo.';
$string['modoverrides:manageoverrides'] = 'Gerir exceções de atividade';
$string['modoverrides:viewoverrides'] = 'Ver exceções de atividade';
$string['nocutoffdate'] = 'Sem data de fecho';
$string['nodate'] = 'Sem data';
$string['noduedate'] = 'Sem data limite para publicar';
$string['nooverridedata'] = 'Deve alterar pelo menos uma das datas da atividade.';
$string['nostartdate'] = 'Sem restrição';
$string['override'] = 'Exceção';
$string['overridecannotchange'] = 'O utilizador ou grupo não pode ser alterado';
$string['overridecannotsetbothgroupanduser'] = 'Não é possível definir um utilizador e um grupo ao mesmo tempo';
$string['overridedeletegroupsure'] = 'Tem a certeza de que pretende eliminar a exceção do grupo {$a}?';
$string['overridedeleteusersure'] = 'Tem a certeza de que pretende eliminar a exceção do utilizador {$a}?';
$string['overridegroup'] = 'Grupo da exceção';
$string['overrideinvalidexistingid'] = 'A exceção não existe';
$string['overrideinvalidgroup'] = 'O grupo não existe';
$string['overrideinvaliduser'] = 'O utilizador não existe';
$string['overridemissingdelete'] = 'Não foi possível eliminar as exceções {$a} porque não existem ou não pertencem à atividade indicada';
$string['overridemultiplerecordsexist'] = 'Não é possível criar várias exceções para o mesmo utilizador ou grupo';
$string['overridemustsetuserorgroup'] = 'Deve definir um utilizador ou um grupo';
$string['overridenotfound'] = 'O utilizador ou o grupo não tem uma exceção nesta atividade.';
$string['overrides'] = 'Exceções';
$string['overridesforactivity'] = 'Exceções de {$a}';
$string['overridesnoneforgroups'] = 'Não foram criadas exceções de grupo para esta atividade.';
$string['overridesnoneforusers'] = 'Não foram criadas exceções de utilizador para esta atividade.';
$string['overrideuser'] = 'Utilizador da exceção';
$string['pluginname'] = 'Exceções de atividade';
$string['postingopens'] = 'Poderá publicar neste fórum a partir de {$a}.';
$string['privacy:metadata:core_calendar'] = 'Os utilizadores com uma exceção recebem os seus próprios eventos de calendário com as suas datas.';
$string['privacy:metadata:core_role'] = 'Os utilizadores com uma exceção recebem um papel na atividade, gerido por este plugin, enquanto podem agir fora das datas da atividade.';
$string['privacy:metadata:local_modoverrides'] = 'As datas da atividade alteradas para um utilizador.';
$string['privacy:metadata:local_modoverrides:userid'] = 'O id do utilizador ao qual a exceção se aplica.';
$string['privacy:metadata:local_modoverrides_date'] = 'As datas definidas por uma exceção.';
$string['privacy:metadata:local_modoverrides_date:name'] = 'A data alterada, como a data de fecho.';
$string['privacy:metadata:local_modoverrides_date:value'] = 'A data do utilizador.';
$string['reverttodefaults'] = 'Repor os valores da atividade';
$string['save'] = 'Guardar';
$string['saveoverrideandstay'] = 'Guardar e introduzir outra exceção';
$string['taskcheckevents'] = 'Verificar os eventos do calendário das exceções de atividade';
$string['tasksyncoverrides'] = 'Aplicar exceções de atividade';
$string['useroverrides'] = 'Exceções de utilizador';
$string['usersnone'] = 'Nenhum utilizador pode participar nesta atividade.';
$string['workshopphaseswitchwarning'] = 'Este workshop passa automaticamente para a fase de avaliação após o prazo de submissão. A partir daí ninguém pode submeter, pelo que um prazo de submissão posterior numa exceção não tem efeito. O workshop só permite submeter na fase de submissão e avaliar na fase de avaliação.';
$string['workshopphasewarning'] = 'O workshop só permite submeter na fase de submissão e avaliar na fase de avaliação. Estas datas prolongam os prazos do utilizador dentro da fase atual: quando o workshop muda de fase, deixam de se aplicar. Enquanto tem a prorrogação, o plano do workshop indica-lhe que os prazos não se lhe aplicam.';
$string['wscmidoridnumber'] = 'Indique o id do módulo da disciplina ou o número ID da atividade, mas não os dois.';
$string['wsinvalididnumber'] = 'Não existe exatamente uma atividade com o número ID {$a} na disciplina.';
$string['wsinvalidsetting'] = '{$a} não pode ser alterado com uma exceção nesta atividade.';
$string['wsinvalidvalue'] = 'O valor de {$a} não é válido.';
$string['wsmodulenotsupported'] = 'Não é possível gerir exceções em atividades do tipo {$a}.';
$string['wsoverrideerror'] = 'Erro em overrides[{$a->index}] ({$a->errorcode}): {$a->error}';
$string['wssettingrepeated'] = '{$a} é indicado mais de uma vez.';
$string['wstoomanyoverrides'] = 'Uma chamada não pode ter mais de {$a} exceções. Envie-as em várias chamadas.';
