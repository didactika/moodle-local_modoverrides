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
 * Strings for component 'local_modoverrides', language 'it'.
 *
 * @package    local_modoverrides
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitydate:opened'] = 'Aperto:';
$string['activitydate:opens'] = 'Apertura:';
$string['activitynotsupported'] = 'Questa attività non ammette eccezioni.';
$string['addnewgroupoverride'] = 'Aggiungi eccezione di gruppo';
$string['addnewuseroverride'] = 'Aggiungi eccezione utente';
$string['allowpostingfrom'] = 'Consenti la pubblicazione dal';
$string['allowpostingfrom_help'] = 'Se abilitato, la proroga si applica da questa data. Prima, l\'utente o il gruppo segue la data limite del forum.';
$string['cutoffbeforestart'] = 'La data limite deve essere successiva alla data da cui è consentita la pubblicazione.';
$string['cutoffdate'] = 'Data limite';
$string['cutoffdate_help'] = 'Se abilitato, l\'utente o il gruppo può continuare a pubblicare dopo la data limite del forum fino a questa data. Se disabilitato, può continuare a pubblicare senza limite.';
$string['cutoffdatereachedopens'] = 'La data limite per pubblicare in questo forum è passata, ma potrai pubblicarvi a partire da {$a}.';
$string['duebeforestart'] = 'La data di scadenza non può essere precedente alla data da cui è consentito pubblicare.';
$string['duedate'] = 'Data di scadenza';
$string['duedate_help'] = 'Se abilitato, l\'utente o il gruppo vede questa data di scadenza al posto di quella del forum. Come con quella del forum, si può continuare a pubblicare dopo: per impedirlo usa la data limite. Se disabilitato, non ha una data di scadenza.';
$string['editoverride'] = 'Modifica eccezione';
$string['eventoverridecreated'] = 'Eccezione dell\'attività creata';
$string['eventoverridedeleted'] = 'Eccezione dell\'attività eliminata';
$string['eventoverrideupdated'] = 'Eccezione dell\'attività aggiornata';
$string['extendedroledescription'] = 'Assegnato automaticamente dalle eccezioni delle attività quando un utente può agire fuori dalle date dell\'attività, ad esempio pubblicare dopo la data limite del forum. Non può essere assegnato manualmente.';
$string['extendedrolename'] = 'Date dell\'attività estese';
$string['groupoverrides'] = 'Eccezioni di gruppo';
$string['groupsnone'] = 'Non ci sono gruppi a cui puoi accedere.';
$string['inactiveoverridehelp'] = '* Questo utente non può partecipare a questa attività o non è interessato dalle eccezioni, quindi l\'eccezione non ha effetto.';
$string['ineffectivedate'] = '{$a->setting}: {$a->message}';
$string['ineffectiveend'] = 'Un\'eccezione può solo estendere le date dell\'attività, mai restringerle. Questa fine è precedente a quella dell\'attività, o l\'attività non ne ha, quindi l\'utente può continuare fino alla fine dell\'attività.';
$string['ineffectivepostingfrom'] = 'Un\'eccezione può solo estendere le date del forum, mai restringerle. Tutti possono pubblicare fino alla data limite del forum, quindi un inizio di pubblicazione precedente, o in un forum senza data limite, non ha effetto.';
$string['ineffectivestart'] = 'Un\'eccezione può solo estendere le date dell\'attività, mai restringerle. Questo inizio è successivo a quello dell\'attività, o l\'attività non ne ha, quindi non impedisce all\'utente di partecipare prima.';
$string['invalidoverrideid'] = 'Id eccezione non valido';
$string['invalidtimelimit'] = 'Il limite di tempo non può essere negativo.';
$string['modoverrides:manageoverrides'] = 'Gestire le eccezioni delle attività';
$string['modoverrides:viewoverrides'] = 'Visualizzare le eccezioni delle attività';
$string['nocutoffdate'] = 'Nessuna data limite';
$string['nodate'] = 'Nessuna data';
$string['noduedate'] = 'Nessuna data di scadenza';
$string['nooverridedata'] = 'È necessario modificare almeno una delle date dell\'attività.';
$string['nostartdate'] = 'Nessuna restrizione';
$string['override'] = 'Eccezione';
$string['overridecannotchange'] = 'L\'utente o il gruppo non può essere modificato';
$string['overridecannotsetbothgroupanduser'] = 'Non è possibile impostare contemporaneamente un utente e un gruppo';
$string['overridedeletegroupsure'] = 'Sei sicuro di voler eliminare l\'eccezione per il gruppo {$a}?';
$string['overridedeleteusersure'] = 'Sei sicuro di voler eliminare l\'eccezione per l\'utente {$a}?';
$string['overridegroup'] = 'Gruppo dell\'eccezione';
$string['overrideinvalidexistingid'] = 'L\'eccezione non esiste';
$string['overrideinvalidgroup'] = 'Il gruppo non esiste';
$string['overrideinvaliduser'] = 'L\'utente non esiste';
$string['overridemissingdelete'] = 'Non è stato possibile eliminare le eccezioni {$a} perché non esistono o non appartengono all\'attività indicata';
$string['overridemultiplerecordsexist'] = 'Non è possibile creare più eccezioni per lo stesso utente o gruppo';
$string['overridemustsetuserorgroup'] = 'È necessario impostare un utente o un gruppo';
$string['overridenotfound'] = 'L\'utente o il gruppo non ha un\'eccezione in questa attività.';
$string['overrides'] = 'Eccezioni';
$string['overridesforactivity'] = 'Eccezioni per {$a}';
$string['overridesnoneforgroups'] = 'Non sono state create eccezioni di gruppo per questa attività.';
$string['overridesnoneforusers'] = 'Non sono state create eccezioni utente per questa attività.';
$string['overrideuser'] = 'Utente dell\'eccezione';
$string['pluginname'] = 'Eccezioni delle attività';
$string['privacy:metadata:core_calendar'] = 'Gli utenti con un\'eccezione ricevono i propri eventi del calendario con le loro date.';
$string['privacy:metadata:core_role'] = 'Gli utenti con un\'eccezione ricevono un ruolo nell\'attività, gestito da questo plugin, finché possono agire fuori dalle date dell\'attività.';
$string['privacy:metadata:local_modoverrides'] = 'Le date dell\'attività modificate per un utente.';
$string['privacy:metadata:local_modoverrides:userid'] = 'L\'id dell\'utente a cui si applica l\'eccezione.';
$string['privacy:metadata:local_modoverrides_date'] = 'Le date impostate da un\'eccezione.';
$string['privacy:metadata:local_modoverrides_date:name'] = 'La data modificata, ad esempio la data limite.';
$string['privacy:metadata:local_modoverrides_date:value'] = 'La data dell\'utente.';
$string['reverttodefaults'] = 'Ripristina i valori dell\'attività';
$string['save'] = 'Salva';
$string['saveoverrideandstay'] = 'Salva e inserisci un\'altra eccezione';
$string['taskcheckevents'] = 'Controlla gli eventi del calendario delle eccezioni delle attività';
$string['tasksyncoverrides'] = 'Applica le eccezioni delle attività';
$string['useroverrides'] = 'Eccezioni utente';
$string['usersnone'] = 'Nessun utente può partecipare a questa attività.';
$string['workshopphaseswitchwarning'] = 'Questo workshop passa automaticamente alla fase di valutazione dopo la scadenza delle consegne. Da allora nessuno può consegnare, quindi una scadenza di consegna successiva in un\'eccezione non ha effetto. Il workshop consente di consegnare solo nella fase di consegna e di valutare solo nella fase di valutazione.';
$string['workshopphasewarning'] = 'Il workshop consente di consegnare solo nella fase di consegna e di valutare solo nella fase di valutazione. Queste date estendono l\'utente nella fase attuale: quando il workshop cambia fase, non si applicano più. Durante l\'estensione, il piano del workshop gli indica che le scadenze non valgono per lui.';
$string['wscmidoridnumber'] = 'Indicare l\'id del modulo del corso o il codice identificativo dell\'attività, ma non entrambi.';
$string['wsinvalididnumber'] = 'Non esiste esattamente una attività con il codice identificativo {$a} nel corso.';
$string['wsinvalidsetting'] = '{$a} non può essere modificato con un\'eccezione in questa attività.';
$string['wsinvalidvalue'] = 'Il valore di {$a} non è valido.';
$string['wsmodulenotsupported'] = 'Non è possibile gestire le eccezioni nelle attività {$a}.';
$string['wsoverrideerror'] = 'Errore in overrides[{$a->index}] ({$a->errorcode}): {$a->error}';
$string['wssettingrepeated'] = '{$a} è indicato più di una volta.';
$string['wstoomanyoverrides'] = 'Una chiamata non può avere più di {$a} eccezioni. Inviale in più chiamate.';
