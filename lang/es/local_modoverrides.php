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
 * Strings for component 'local_modoverrides', language 'es'.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitydate:opened'] = 'Abierto:';
$string['activitydate:opens'] = 'Apertura:';
$string['activitynotsupported'] = 'Esta actividad no admite excepciones.';
$string['addnewgroupoverride'] = 'Agregar excepción de grupo';
$string['addnewuseroverride'] = 'Agregar excepción de usuario';
$string['allowpostingfrom'] = 'Permitir publicar desde';
$string['allowpostingfrom_help'] = 'Si está habilitado, la prórroga se aplica desde esta fecha. Antes, el usuario o grupo sigue la fecha límite del foro.';
$string['cutoffbeforestart'] = 'La fecha límite debe ser posterior a la fecha desde la que se permite publicar.';
$string['cutoffdate'] = 'Fecha límite';
$string['cutoffdate_help'] = 'Si está habilitado, el usuario o grupo puede seguir publicando después de la fecha límite del foro hasta esta fecha. Si está deshabilitado, puede seguir publicando sin límite.';
$string['cutoffdatereachedopens'] = 'La fecha límite para publicar en este foro ha pasado, pero podrás publicar en él desde el {$a}.';
$string['duebeforestart'] = 'La fecha de entrega no puede ser anterior a la fecha desde la que se permite publicar.';
$string['duedate'] = 'Fecha de entrega';
$string['duedate_help'] = 'Si está habilitado, el usuario o grupo ve esta fecha de entrega en lugar de la del foro. Como con la del foro, se puede seguir publicando después: para impedirlo, usa la fecha límite. Si está deshabilitado, no tiene fecha de entrega.';
$string['editoverride'] = 'Editar excepción';
$string['eventoverridecreated'] = 'Excepción de actividad creada';
$string['eventoverridedeleted'] = 'Excepción de actividad eliminada';
$string['eventoverrideupdated'] = 'Excepción de actividad actualizada';
$string['extendedroledescription'] = 'Asignado automáticamente por las excepciones de actividad mientras un usuario puede actuar fuera de las fechas de la actividad, como publicar después de la fecha límite del foro. No se puede asignar manualmente.';
$string['extendedrolename'] = 'Fechas de actividad extendidas';
$string['groupoverrides'] = 'Excepciones de grupo';
$string['groupsnone'] = 'No hay grupos a los que tengas acceso.';
$string['inactiveoverridehelp'] = '* Este usuario no puede participar en esta actividad o no se ve afectado por las excepciones, por lo que la excepción no tiene efecto.';
$string['ineffectivedate'] = '{$a->setting}: {$a->message}';
$string['ineffectiveend'] = 'Una excepción solo puede ampliar las fechas de la actividad, nunca restringirlas. Este fin es anterior al de la actividad, o la actividad no tiene, así que el usuario puede seguir participando hasta el fin de la actividad.';
$string['ineffectivepostingfrom'] = 'Una excepción solo puede ampliar las fechas del foro, nunca restringirlas. Todos pueden publicar hasta la fecha límite del foro, así que un inicio de publicación anterior a ella, o en un foro sin fecha límite, no tiene efecto.';
$string['ineffectivestart'] = 'Una excepción solo puede ampliar las fechas de la actividad, nunca restringirlas. Este inicio es posterior al de la actividad, o la actividad no tiene, así que no impide participar al usuario antes de él.';
$string['invalidoverrideid'] = 'Id de excepción no válido';
$string['invalidtimelimit'] = 'El límite de tiempo no puede ser negativo.';
$string['modoverrides:manageoverrides'] = 'Gestionar excepciones de actividad';
$string['modoverrides:viewoverrides'] = 'Ver excepciones de actividad';
$string['nocutoffdate'] = 'Sin fecha límite';
$string['nodate'] = 'Sin fecha';
$string['noduedate'] = 'Sin fecha de entrega';
$string['nooverridedata'] = 'Debe cambiar al menos una de las fechas de la actividad.';
$string['nostartdate'] = 'Sin restricción';
$string['override'] = 'Excepción';
$string['overridecannotchange'] = 'No se puede cambiar el usuario o el grupo';
$string['overridecannotsetbothgroupanduser'] = 'No se pueden establecer un usuario y un grupo a la vez';
$string['overridedeletegroupsure'] = '¿Está seguro de que quiere eliminar la excepción del grupo {$a}?';
$string['overridedeleteusersure'] = '¿Está seguro de que quiere eliminar la excepción del usuario {$a}?';
$string['overridegroup'] = 'Grupo de la excepción';
$string['overrideinvalidexistingid'] = 'La excepción no existe';
$string['overrideinvalidgroup'] = 'El grupo no existe';
$string['overrideinvaliduser'] = 'El usuario no existe';
$string['overridemissingdelete'] = 'No se pudieron eliminar las excepciones {$a} porque no existen o no pertenecen a la actividad indicada';
$string['overridemultiplerecordsexist'] = 'No se pueden crear varias excepciones para el mismo usuario o grupo';
$string['overridemustsetuserorgroup'] = 'Debe establecer un usuario o un grupo';
$string['overridenotfound'] = 'El usuario o el grupo no tiene una excepción en esta actividad.';
$string['overrides'] = 'Excepciones';
$string['overridesforactivity'] = 'Excepciones de {$a}';
$string['overridesnoneforgroups'] = 'No se han creado excepciones de grupo para esta actividad.';
$string['overridesnoneforusers'] = 'No se han creado excepciones de usuario para esta actividad.';
$string['overrideuser'] = 'Usuario de la excepción';
$string['pluginname'] = 'Excepciones de actividad';
$string['privacy:metadata:core_calendar'] = 'Los usuarios con una excepción reciben sus propios eventos de calendario con sus fechas.';
$string['privacy:metadata:core_role'] = 'Los usuarios con una excepción reciben un rol en la actividad, gestionado por este plugin, mientras pueden actuar fuera de las fechas de la actividad.';
$string['privacy:metadata:local_modoverrides'] = 'Las fechas de la actividad cambiadas para un usuario.';
$string['privacy:metadata:local_modoverrides:userid'] = 'El id del usuario al que se aplica la excepción.';
$string['privacy:metadata:local_modoverrides_date'] = 'Las fechas que fija una excepción.';
$string['privacy:metadata:local_modoverrides_date:name'] = 'La fecha que se cambia, como la fecha límite.';
$string['privacy:metadata:local_modoverrides_date:value'] = 'La fecha del usuario.';
$string['reverttodefaults'] = 'Volver a los valores de la actividad';
$string['save'] = 'Guardar';
$string['saveoverrideandstay'] = 'Guardar e introducir otra excepción';
$string['taskcheckevents'] = 'Revisar los eventos de calendario de las excepciones de actividad';
$string['tasksyncoverrides'] = 'Aplicar excepciones de actividad';
$string['useroverrides'] = 'Excepciones de usuario';
$string['usersnone'] = 'Ningún usuario puede participar en esta actividad.';
$string['workshopphaseswitchwarning'] = 'Este taller pasa automáticamente a la fase de evaluación después de la fecha límite de envío. Desde entonces nadie puede enviar, así que una fecha límite de envío posterior en una excepción no tiene efecto. El taller solo deja enviar en la fase de envío y evaluar en la fase de evaluación.';
$string['workshopphasewarning'] = 'El taller solo deja enviar en la fase de envío y evaluar en la fase de evaluación. Estas fechas amplían el plazo del usuario dentro de la fase actual: cuando el taller cambia de fase, dejan de aplicarse. Mientras tiene la ampliación, el plan del taller le indica que no se le aplican los plazos.';
$string['wscmidoridnumber'] = 'Indique el id del módulo del curso o el número ID de la actividad, pero no los dos.';
$string['wsinvalididnumber'] = 'No hay exactamente una actividad con el número ID {$a} en el curso.';
$string['wsinvalidsetting'] = '{$a} no se puede cambiar con una excepción en esta actividad.';
$string['wsinvalidvalue'] = 'El valor de {$a} no es válido.';
$string['wsmodulenotsupported'] = 'No se pueden gestionar excepciones en actividades de tipo {$a}.';
$string['wsoverrideerror'] = 'Error en overrides[{$a->index}] ({$a->errorcode}): {$a->error}';
$string['wssettingrepeated'] = '{$a} se indica más de una vez.';
$string['wstoomanyoverrides'] = 'Una llamada no puede tener más de {$a} excepciones. Envíelas en varias llamadas.';
