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
$string['activitynotsupported'] = 'Questa attività non ammette personalizzazioni.';
$string['addnewgroupoverride'] = 'Aggiungi personalizzazione di gruppo';
$string['addnewuseroverride'] = 'Aggiungi personalizzazione individuale';
$string['allowpostingfrom'] = 'Consenti la pubblicazione dal';
$string['allowpostingfrom_help'] = 'Se abilitato, la proroga si applica da questa data. Prima, l\'utente o il gruppo segue la data limite del forum.';
$string['cutoffbeforestart'] = 'La data limite deve essere successiva alla data da cui è consentita la pubblicazione.';
$string['cutoffdate'] = 'Data limite';
$string['cutoffdate_help'] = 'Se abilitato, l\'utente o il gruppo può continuare a pubblicare dopo la data limite del forum fino a questa data. Se disabilitato, può continuare a pubblicare senza limite.';
$string['duebeforestart'] = 'La data di scadenza non può essere precedente alla data da cui è consentito pubblicare.';
$string['duedate'] = 'Data di scadenza';
$string['duedate_help'] = 'Se abilitato, l\'utente o il gruppo vede questa data di scadenza al posto di quella del forum. Come con quella del forum, si può continuare a pubblicare dopo: per impedirlo usa la data limite. Se disabilitato, non ha una data di scadenza.';
$string['editoverride'] = 'Modifica personalizzazione';
$string['eventoverridecreated'] = 'Personalizzazione dell\'attività creata';
$string['eventoverridedeleted'] = 'Personalizzazione dell\'attività eliminata';
$string['eventoverrideupdated'] = 'Personalizzazione dell\'attività aggiornata';
$string['extendedroledescription'] = 'Assegnato automaticamente dalle personalizzazioni delle attività quando un utente può agire fuori dalle date dell\'attività, ad esempio pubblicare dopo la data limite del forum. Non può essere assegnato manualmente.';
$string['extendedrolename'] = 'Date dell\'attività estese';
$string['groupoverrides'] = 'Personalizzazioni di gruppo';
$string['groupsnone'] = 'Non ci sono gruppi a cui puoi accedere.';
$string['inactiveoverridehelp'] = '* Questo utente non può partecipare a questa attività o non è interessato dalle personalizzazioni, quindi la personalizzazione non ha effetto.';
$string['ineffectivedate'] = '{$a->setting}: {$a->message}';
$string['ineffectiveend'] = 'Una personalizzazione può solo estendere le date dell\'attività, mai restringerle. Questa fine è precedente a quella dell\'attività, o l\'attività non ne ha, quindi l\'utente può continuare fino alla fine dell\'attività.';
$string['ineffectivepostingfrom'] = 'Una personalizzazione può solo estendere le date del forum, mai restringerle. Tutti possono pubblicare fino alla data limite del forum, quindi un inizio di pubblicazione precedente non ha effetto, né in un forum senza data limite.';
$string['ineffectivestart'] = 'Una personalizzazione può solo estendere le date dell\'attività, mai restringerle. Questo inizio è successivo a quello dell\'attività, o l\'attività non ne ha, quindi non impedisce all\'utente di partecipare prima.';
$string['invalidoverrideid'] = 'Id personalizzazione non valido';
$string['invalidtimelimit'] = 'Il limite di tempo non può essere negativo.';
$string['modoverrides:manageoverrides'] = 'Gestire le personalizzazioni delle attività';
$string['modoverrides:viewoverrides'] = 'Visualizzare le personalizzazioni delle attività';
$string['nocutoffdate'] = 'Nessuna data limite';
$string['nodate'] = 'Nessuna data';
$string['noduedate'] = 'Nessuna data di scadenza';
$string['nooverridedata'] = 'È necessario modificare almeno una delle date dell\'attività.';
$string['nostartdate'] = 'Nessuna restrizione';
$string['override'] = 'Personalizzazione';
$string['overridecannotchange'] = 'L\'utente o il gruppo non può essere modificato';
$string['overridecannotsetbothgroupanduser'] = 'Non è possibile impostare contemporaneamente un utente e un gruppo';
$string['overridedeletegroupsure'] = 'Sei sicuro di voler eliminare la personalizzazione per il gruppo {$a}?';
$string['overridedeleteusersure'] = 'Sei sicuro di voler eliminare la personalizzazione per l\'utente {$a}?';
$string['overridegroup'] = 'Gruppo della personalizzazione';
$string['overrideinvalidexistingid'] = 'La personalizzazione non esiste';
$string['overrideinvalidgroup'] = 'Il gruppo non esiste';
$string['overrideinvaliduser'] = 'L\'utente non esiste';
$string['overridemissingdelete'] = 'Non è stato possibile eliminare le personalizzazioni {$a} perché non esistono o non appartengono all\'attività indicata';
$string['overridemultiplerecordsexist'] = 'Non è possibile creare più personalizzazioni per lo stesso utente o gruppo';
$string['overridemustsetuserorgroup'] = 'È necessario impostare un utente o un gruppo';
$string['overridenotfound'] = 'L\'utente o il gruppo non ha una personalizzazione in questa attività.';
$string['overrides'] = 'Personalizzazioni';
$string['overridesforactivity'] = 'Personalizzazioni per {$a}';
$string['overridesnoneforgroups'] = 'Non sono state create personalizzazioni di gruppo per questa attività.';
$string['overridesnoneforusers'] = 'Non sono state create personalizzazioni individuali per questa attività.';
$string['overrideuser'] = 'Utente della personalizzazione';
$string['pluginname'] = 'Personalizzazioni delle attività';
$string['postingopens'] = 'Potrai pubblicare in questo forum a partire da {$a}.';
$string['privacy:metadata:core_calendar'] = 'Gli utenti con una personalizzazione ricevono i propri eventi del calendario con le loro date.';
$string['privacy:metadata:core_role'] = 'Gli utenti con una personalizzazione ricevono un ruolo nell\'attività, gestito da questo plugin, finché possono agire fuori dalle date dell\'attività.';
$string['privacy:metadata:local_modoverrides'] = 'Le date dell\'attività modificate per un utente.';
$string['privacy:metadata:local_modoverrides:userid'] = 'L\'id dell\'utente a cui si applica la personalizzazione.';
$string['privacy:metadata:local_modoverrides_date'] = 'Le date impostate da una personalizzazione.';
$string['privacy:metadata:local_modoverrides_date:name'] = 'La data modificata, ad esempio la data limite.';
$string['privacy:metadata:local_modoverrides_date:value'] = 'La data dell\'utente.';
$string['reverttodefaults'] = 'Ripristina i valori dell\'attività';
$string['save'] = 'Salva';
$string['saveoverrideandstay'] = 'Salva e inserisci un\'altra personalizzazione';
$string['taskcheckevents'] = 'Controlla gli eventi del calendario delle personalizzazioni delle attività';
$string['tasksyncoverrides'] = 'Applica le personalizzazioni delle attività';
$string['useroverrides'] = 'Personalizzazioni individuali';
$string['usersnone'] = 'Nessun utente può partecipare a questa attività.';
$string['workshopphaseswitchwarning'] = 'Questo workshop passa automaticamente alla fase di valutazione dopo la scadenza delle consegne. Da allora nessuno può consegnare, quindi una scadenza di consegna successiva in una personalizzazione non ha effetto. Il workshop consente di consegnare solo nella fase di consegna e di valutare solo nella fase di valutazione.';
$string['workshopphasewarning'] = 'Il workshop consente di consegnare solo nella fase di consegna e di valutare solo nella fase di valutazione. Queste date estendono le scadenze dell\'utente nella fase attuale: quando il workshop cambia fase, non si applicano più. Durante l\'estensione, il piano del workshop gli indica che le scadenze non valgono per lui.';
$string['wscmidoridnumber'] = 'Indicare l\'id del modulo del corso o il codice identificativo dell\'attività, ma non entrambi.';
$string['wsinvalididnumber'] = 'Non esiste esattamente un\'attività con il codice identificativo {$a} nel corso.';
$string['wsinvalidsetting'] = '{$a} non può essere modificato con una personalizzazione in questa attività.';
$string['wsinvalidvalue'] = 'Il valore di {$a} non è valido.';
$string['wsmodulenotsupported'] = 'Non è possibile gestire le personalizzazioni nelle attività {$a}.';
$string['wsoverrideerror'] = 'Errore in overrides[{$a->index}] ({$a->errorcode}): {$a->error}';
$string['wssettingrepeated'] = '{$a} è indicato più di una volta.';
$string['wstoomanyoverrides'] = 'Una chiamata non può avere più di {$a} personalizzazioni. Inviale in più chiamate.';
