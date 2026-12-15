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
 * ArchLab assignment submission editor and read-only viewer.
 *
 * @module     assignsubmission_archlab/editor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {parseConfig} from 'filter_archlab/schema';
import {presetById} from 'filter_archlab/presets';
import {mount as mountNumbers} from 'filter_archlab/modules/numbers';
import {mount as mountCpu} from 'filter_archlab/modules/cpu';
import {mount as mountBuild} from 'filter_archlab/modules/build';
import {mount as mountBios} from 'filter_archlab/modules/bios';
import {mount as mountMemory} from 'filter_archlab/modules/memory';
import {mount as mountProcesses} from 'filter_archlab/modules/processes';
import {mount as mountFiles} from 'filter_archlab/modules/files';
import {mount as mountInstall} from 'filter_archlab/modules/install';

const MOUNTERS = {
    numbers: mountNumbers,
    cpu: mountCpu,
    build: mountBuild,
    bios: mountBios,
    memory: mountMemory,
    processes: mountProcesses,
    files: mountFiles,
    install: mountInstall,
};

/**
 * Resolve ArchLab configuration from custom JSON or preset id.
 *
 * @param {string} presetId
 * @param {string} configJson
 * @returns {Object|null}
 */
const resolveConfig = (presetId, configJson) => {
    if (configJson) {
        const parsed = parseConfig(configJson);
        if (parsed && parsed.config) {
            return parsed.config;
        }
    }
    return presetById(presetId || 'numbers-dec-bin') || presetById('numbers-dec-bin');
};

/**
 * Safely parse saved state JSON.
 *
 * @param {string} raw
 * @returns {Object}
 */
const parseState = (raw) => {
    if (!raw) {
        return {};
    }
    try {
        const obj = JSON.parse(raw);
        return obj && typeof obj === 'object' ? obj : {};
    } catch (e) {
        return {};
    }
};

/**
 * Mount the interactive ArchLab workspace inside the submission form.
 *
 * @param {string} hostId
 * @param {string} fieldName
 * @param {string} presetId
 * @param {string} configJson
 */
export const initEditor = async(hostId, fieldName, presetId = 'numbers-dec-bin', configJson = '') => {
    const host = document.getElementById(hostId);
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!host || !input) {
        return;
    }
    const cfg = resolveConfig(presetId, configJson);
    if (!cfg || !MOUNTERS[cfg.module]) {
        return;
    }
    let api = null;
    const saved = parseState(input.value);
    api = await MOUNTERS[cfg.module](host, cfg, cfg.title || cfg.preset || cfg.module, {
        state: saved,
        onChange: () => {
            if (api && typeof api.get === 'function') {
                input.value = JSON.stringify(api.get());
            }
        },
    });
    if (api && typeof api.get === 'function' && !input.value) {
        input.value = JSON.stringify(api.get());
    }
};

/**
 * Mount the read-only ArchLab viewer for grading and review.
 *
 * @param {string} hostId
 * @param {string} payload
 * @param {string} presetId
 * @param {string} configJson
 */
export const initViewer = async(hostId, payload, presetId = 'numbers-dec-bin', configJson = '') => {
    const host = document.getElementById(hostId);
    if (!host || !payload) {
        return;
    }
    const cfg = resolveConfig(presetId, configJson);
    if (!cfg || !MOUNTERS[cfg.module]) {
        return;
    }
    await MOUNTERS[cfg.module](host, cfg, cfg.title || cfg.preset || cfg.module, {
        state: parseState(payload),
        readonly: true,
    });
    host.querySelectorAll('input, select, textarea').forEach((el) => {
        el.disabled = true;
    });
};
