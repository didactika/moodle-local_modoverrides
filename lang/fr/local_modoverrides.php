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
 * Strings for component 'local_modoverrides', language 'fr'.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitydate:opened'] = 'Ouvert :';
$string['activitydate:opens'] = 'Ouverture :';
$string['activitynotsupported'] = 'Cette activité ne permet pas de dérogations.';
$string['addnewgroupoverride'] = 'Ajouter une dérogation de groupe';
$string['addnewuseroverride'] = 'Ajouter une dérogation utilisateur';
$string['allowpostingfrom'] = 'Autoriser la publication à partir du';
$string['allowpostingfrom_help'] = 'Si activé, la prolongation s\'applique à partir de cette date. Avant, l\'utilisateur ou le groupe suit la date limite du forum.';
$string['cutoffbeforestart'] = 'La date limite doit être postérieure à la date à partir de laquelle la publication est autorisée.';
$string['cutoffdate'] = 'Date limite';
$string['cutoffdate_help'] = 'Si activé, l\'utilisateur ou le groupe peut continuer à publier après la date limite du forum jusqu\'à cette date. Si désactivé, il peut continuer à publier sans limite.';
$string['cutoffdatereachedopens'] = 'La date limite pour publier dans ce forum est passée, mais vous pourrez y publier à partir du {$a}.';
$string['duebeforestart'] = 'La date de remise ne peut pas être antérieure à la date à partir de laquelle la publication est autorisée.';
$string['duedate'] = 'Date de remise';
$string['duedate_help'] = 'Si activé, l\'utilisateur ou le groupe voit cette date de remise au lieu de celle du forum. Comme avec celle du forum, la publication reste possible après cette date : utilisez la date limite pour l\'empêcher. Si désactivé, il n\'a pas de date de remise.';
$string['editoverride'] = 'Modifier la dérogation';
$string['eventoverridecreated'] = 'Dérogation d\'activité créée';
$string['eventoverridedeleted'] = 'Dérogation d\'activité supprimée';
$string['eventoverrideupdated'] = 'Dérogation d\'activité modifiée';
$string['extendedroledescription'] = 'Attribué automatiquement par les dérogations d\'activité lorsqu\'un utilisateur peut agir en dehors des dates de l\'activité, par exemple publier après la date limite du forum. Il ne peut pas être attribué manuellement.';
$string['extendedrolename'] = 'Dates d\'activité prolongées';
$string['groupoverrides'] = 'Dérogations de groupe';
$string['groupsnone'] = 'Il n\'y a aucun groupe auquel vous avez accès.';
$string['inactiveoverridehelp'] = '* Cet utilisateur ne peut pas participer à cette activité ou n\'est pas concerné par les dérogations, la dérogation n\'a donc aucun effet.';
$string['ineffectivedate'] = '{$a->setting} : {$a->message}';
$string['ineffectiveend'] = 'Une dérogation peut seulement prolonger les dates de l\'activité, jamais les restreindre. Cette fin est antérieure à celle de l\'activité, ou l\'activité n\'en a pas, l\'utilisateur peut donc continuer jusqu\'à la fin de l\'activité.';
$string['ineffectivepostingfrom'] = 'Une dérogation peut seulement prolonger les dates du forum, jamais les restreindre. Tout le monde peut publier jusqu\'à la date limite du forum, donc un début de publication antérieur à celle-ci, ou dans un forum sans date limite, n\'a aucun effet.';
$string['ineffectivestart'] = 'Une dérogation peut seulement prolonger les dates de l\'activité, jamais les restreindre. Ce début est postérieur à celui de l\'activité, ou l\'activité n\'en a pas, il n\'empêche donc pas l\'utilisateur de participer avant.';
$string['invalidoverrideid'] = 'Identifiant de dérogation non valide';
$string['invalidtimelimit'] = 'La limite de temps ne peut pas être négative.';
$string['modoverrides:manageoverrides'] = 'Gérer les dérogations d\'activité';
$string['modoverrides:viewoverrides'] = 'Voir les dérogations d\'activité';
$string['nocutoffdate'] = 'Pas de date limite';
$string['nodate'] = 'Aucune date';
$string['noduedate'] = 'Pas de date de remise';
$string['nooverridedata'] = 'Vous devez modifier au moins une des dates de l\'activité.';
$string['nostartdate'] = 'Aucune restriction';
$string['override'] = 'Dérogation';
$string['overridecannotchange'] = 'L\'utilisateur ou le groupe ne peut pas être modifié';
$string['overridecannotsetbothgroupanduser'] = 'Un utilisateur et un groupe ne peuvent pas être définis en même temps';
$string['overridedeletegroupsure'] = 'Voulez-vous vraiment supprimer la dérogation du groupe {$a} ?';
$string['overridedeleteusersure'] = 'Voulez-vous vraiment supprimer la dérogation de l\'utilisateur {$a} ?';
$string['overridegroup'] = 'Groupe de la dérogation';
$string['overrideinvalidexistingid'] = 'La dérogation n\'existe pas';
$string['overrideinvalidgroup'] = 'Le groupe n\'existe pas';
$string['overrideinvaliduser'] = 'L\'utilisateur n\'existe pas';
$string['overridemissingdelete'] = 'Les dérogations {$a} n\'ont pas pu être supprimées car elles n\'existent pas ou n\'appartiennent pas à l\'activité indiquée';
$string['overridemultiplerecordsexist'] = 'Plusieurs dérogations ne peuvent pas être créées pour le même utilisateur ou groupe';
$string['overridemustsetuserorgroup'] = 'Un utilisateur ou un groupe doit être défini';
$string['overridenotfound'] = 'L\'utilisateur ou le groupe n\'a pas de dérogation dans cette activité.';
$string['overrides'] = 'Dérogations';
$string['overridesforactivity'] = 'Dérogations pour {$a}';
$string['overridesnoneforgroups'] = 'Aucune dérogation de groupe n\'a été créée pour cette activité.';
$string['overridesnoneforusers'] = 'Aucune dérogation utilisateur n\'a été créée pour cette activité.';
$string['overrideuser'] = 'Utilisateur de la dérogation';
$string['pluginname'] = 'Dérogations d\'activité';
$string['privacy:metadata:core_calendar'] = 'Les utilisateurs ayant une dérogation reçoivent leurs propres événements de calendrier avec leurs dates.';
$string['privacy:metadata:core_role'] = 'Les utilisateurs ayant une dérogation reçoivent un rôle dans l\'activité, géré par ce plugin, tant qu\'ils peuvent agir en dehors des dates de l\'activité.';
$string['privacy:metadata:local_modoverrides'] = 'Les dates de l\'activité modifiées pour un utilisateur.';
$string['privacy:metadata:local_modoverrides:userid'] = 'L\'identifiant de l\'utilisateur concerné par la dérogation.';
$string['privacy:metadata:local_modoverrides_date'] = 'Les dates fixées par une dérogation.';
$string['privacy:metadata:local_modoverrides_date:name'] = 'La date modifiée, par exemple la date limite.';
$string['privacy:metadata:local_modoverrides_date:value'] = 'La date de l\'utilisateur.';
$string['reverttodefaults'] = 'Revenir aux valeurs de l\'activité';
$string['save'] = 'Enregistrer';
$string['saveoverrideandstay'] = 'Enregistrer et saisir une autre dérogation';
$string['taskcheckevents'] = 'Vérifier les événements de calendrier des dérogations d\'activité';
$string['tasksyncoverrides'] = 'Appliquer les dérogations d\'activité';
$string['useroverrides'] = 'Dérogations utilisateur';
$string['usersnone'] = 'Aucun utilisateur ne peut participer à cette activité.';
$string['workshopphaseswitchwarning'] = 'Cet atelier passe automatiquement en phase d\'évaluation après la date limite de remise. Ensuite personne ne peut remettre, donc une date limite de remise plus tardive dans une dérogation n\'a aucun effet. L\'atelier ne permet de remettre qu\'en phase de remise et d\'évaluer qu\'en phase d\'évaluation.';
$string['workshopphasewarning'] = 'L\'atelier ne permet de remettre qu\'en phase de remise et d\'évaluer qu\'en phase d\'évaluation. Ces dates prolongent l\'utilisateur dans la phase actuelle : dès que l\'atelier change de phase, elles ne s\'appliquent plus. Pendant la prolongation, le plan de l\'atelier lui indique que les délais sont ignorés pour lui.';
$string['wscmidoridnumber'] = 'Indiquez l\'id du module de cours ou le numéro d\'identification de l\'activité, mais pas les deux.';
$string['wsinvalididnumber'] = 'Il n\'y a pas exactement une activité avec le numéro d\'identification {$a} dans le cours.';
$string['wsinvalidsetting'] = '{$a} ne peut pas être modifié par une dérogation dans cette activité.';
$string['wsinvalidvalue'] = 'La valeur de {$a} n\'est pas valide.';
$string['wsmodulenotsupported'] = 'Les dérogations ne peuvent pas être gérées dans les activités {$a}.';
$string['wsoverrideerror'] = 'Erreur dans overrides[{$a->index}] ({$a->errorcode}) : {$a->error}';
$string['wssettingrepeated'] = '{$a} est indiqué plusieurs fois.';
$string['wstoomanyoverrides'] = 'Un appel ne peut pas contenir plus de {$a} dérogations. Envoyez-les en plusieurs appels.';
