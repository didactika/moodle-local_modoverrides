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
 * Hides the forum notices about the forum dates for a user with their own dates.
 *
 * The forum renders its cut-off date and due date notices among the other information notices of the discussion list or
 * the discussion, and has no hook to change them. styles.css keeps those notices hidden until this script has found the
 * ones of the forum dates by their text, which the page gives in the language of the user, so the other notices, such as
 * a locked discussion, are shown.
 *
 * @module     local_modoverrides/hide_notice
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @type {string} The information notices of the discussion list and of a discussion. */
const NOTICES = '[id^="discussion-list-"] > .alert-info, [data-content="forum-discussion"] > .alert-info';

/** @type {string} Class of the body once the notices are checked, which shows the other notices. */
const CHECKED = 'local-modoverrides-noticechecked';

/** @type {string} Class of a notice of the forum dates, which hides it. */
const HIDDEN = 'local-modoverrides-hiddennotice';

/**
 * Returns a text with its white space collapsed, as the notice markup adds some around the message.
 *
 * @param {string} text The text.
 * @returns {string}
 */
const normalise = (text) => text.replace(/\s+/g, ' ').trim();

/**
 * Hides the notices with the given messages, and shows the others.
 *
 * @param {string[]} messages The messages of the forum notices that do not apply to the user.
 */
export const init = (messages) => {
    const hide = messages.map(normalise).filter((message) => message !== '');
    document.querySelectorAll(NOTICES).forEach((notice) => {
        const text = normalise(notice.textContent);
        if (hide.some((message) => text.includes(message))) {
            notice.classList.add(HIDDEN);
        }
    });
    document.body.classList.add(CHECKED);
};
