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

/**
 * Mount the interactive ArchLab workspace lazily inside the submission form.
 *
 * @param {string} hostId
 * @param {string} fieldName
 * @param {string} [presetId]
 * @param {string} [configJson]
 * @returns {Promise<void>}
 */
export const initEditor = (hostId, fieldName, presetId = 'numbers-dec-bin', configJson = '') =>
    import('assignsubmission_archlab/editor-lazy').then((mod) => mod.initEditor(hostId, fieldName, presetId, configJson));

/**
 * Mount the read-only ArchLab viewer lazily for grading and review.
 *
 * @param {string} hostId
 * @param {string} payload
 * @param {string} [presetId]
 * @param {string} [configJson]
 * @returns {Promise<void>}
 */
export const initViewer = (hostId, payload, presetId = 'numbers-dec-bin', configJson = '') =>
    import('assignsubmission_archlab/editor-lazy').then((mod) => mod.initViewer(hostId, payload, presetId, configJson));
