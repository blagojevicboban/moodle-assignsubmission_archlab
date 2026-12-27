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
 * Thin entry point for the ArchLab assignment submission editor and read-only viewer.
 *
 * @module     assignsubmission_archlab/editor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';

/**
 * Mount the interactive ArchLab workspace lazily inside the submission form.
 *
 * @param {string} hostId element with data-preset and data-config
 * @param {string} fieldName hidden field that keeps the work
 * @returns {Promise<void>}
 */
export const initEditor = (hostId, fieldName) =>
    import('assignsubmission_archlab/editor-lazy').then((mod) => mod.initEditor(hostId, fieldName))
        .catch(Notification.exception);

/**
 * Mount the read-only ArchLab viewer lazily for grading and review.
 *
 * @param {string} hostId element with data-preset, data-config and data-payload
 * @returns {Promise<void>}
 */
export const initViewer = (hostId) =>
    import('assignsubmission_archlab/editor-lazy').then((mod) => mod.initViewer(hostId))
        .catch(Notification.exception);
