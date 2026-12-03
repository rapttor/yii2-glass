// The glass look on server-rendered pages, without Vue. It applies the saved appearance (light, dark or auto, picture, glass preset, accent)
// and wires a few data attributes. Nothing else: components are plain HTML (docs/PLAIN.md).
//
//   <script type="module">import { glassLite } from '.../glass/lite.js'; glassLite({storage: 'myapp'});</script>
//
//   data-glass-flip                 button: light <-> dark
//   data-glass-scheme="auto|dark|light", data-glass-preset="liquid", data-glass-bg="aurora", data-glass-accent="#3b6cf0" buttons
//   data-glass-open="#id"           button: opens the <dialog id="id"> as a modal sheet; data-glass-close inside it closes it
//   <input type="range" class="...">  keeps the --p fill of a slider in step while it moves
import { applyLook, PRESETS } from './look.js';
import { BACKGROUNDS, DEFAULTS } from './defaults.js';

const read = key => { try { const v = JSON.parse(localStorage.getItem(key)); return v && typeof v === 'object' ? v : {}; } catch { return {}; } };

/**
 * @param {object} options  {storage: 'glass', scheme: 'dark', bg: 'room', preset: 'reflective', accent: '#ff5a36', backgrounds: {key: {l, css}}}
 * @returns {{prefs: object, set: function}}
 */
export function glassLite(options = {}) {
    const {storage = 'glass', backgrounds: extra, ...start} = options;
    const KEY = storage + '.lite', backgrounds = {...BACKGROUNDS, ...extra};
    const prefs = {...DEFAULTS, ...start, ...read(KEY)};
    if (start.preset && PRESETS[start.preset] && !read(KEY).preset) Object.assign(prefs, PRESETS[start.preset], {preset: start.preset});
    const root = document.querySelector('.v4'), bg = document.querySelector('.v4__bg');
    if (!root) throw new Error('glassLite: the page needs <body class="v4 v5">');
    const dark = matchMedia('(prefers-color-scheme: dark)');
    const scheme = () => prefs.scheme === 'auto' ? (dark.matches ? 'dark' : 'light') : prefs.scheme;

    function apply() {
        root.dataset.scheme = scheme();
        applyLook(root, prefs);
        prefs.accent ? root.style.setProperty('--accent-c', prefs.accent) : root.style.removeProperty('--accent-c');
        if (bg) { bg.style.background = (backgrounds[prefs.bg] || backgrounds.room).css; bg.classList.toggle('is-none', prefs.bg === 'theme'); }
        document.querySelectorAll('[data-glass-flip]').forEach(b => b.setAttribute('aria-label', scheme() === 'dark' ? 'Light mode' : 'Dark mode'));
        try { localStorage.setItem(KEY, JSON.stringify(prefs)); } catch { /* storage unavailable: the choice lasts until reload */ }
    }
    function set(values) {
        if (values.preset && PRESETS[values.preset]) { const {l, ...p} = PRESETS[values.preset]; Object.assign(prefs, p); }
        Object.assign(prefs, values); apply();
    }

    document.addEventListener('click', e => {
        const t = e.target.closest('[data-glass-flip],[data-glass-scheme],[data-glass-preset],[data-glass-bg],[data-glass-accent],[data-glass-open],[data-glass-close]');
        if (!t) return;
        const d = t.dataset;
        if ('glassFlip' in d) set({scheme: scheme() === 'dark' ? 'light' : 'dark'});
        else if (d.glassScheme) set({scheme: d.glassScheme});
        else if (d.glassPreset) set({preset: d.glassPreset});
        else if (d.glassBg) set({bg: d.glassBg});
        else if ('glassAccent' in d) set({accent: d.glassAccent});
        else if (d.glassOpen) document.querySelector(d.glassOpen)?.showModal?.();
        else if ('glassClose' in d) t.closest('dialog')?.close();
    });
    // a click on the dimmed area (the dialog element itself) closes a sheet
    document.addEventListener('click', e => { if (e.target instanceof HTMLDialogElement && e.target.classList.contains('sheet')) e.target.close(); });
    document.addEventListener('input', e => {
        const r = e.target;
        if (r instanceof HTMLInputElement && r.type === 'range') r.style.setProperty('--p', (r.value - (r.min || 0)) / ((r.max || 100) - (r.min || 0)) * 100 + '%');
    });
    document.querySelectorAll('.slider input[type=range]').forEach(r => r.dispatchEvent(new Event('input', {bubbles: true})));
    dark.addEventListener('change', () => { if (prefs.scheme === 'auto') apply(); });
    document.querySelector('.v4').classList.add('ready');
    apply();
    return {prefs, set};
}
