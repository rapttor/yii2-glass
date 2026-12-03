// Starting appearance and the built-in pictures. No Vue here: lite.js (plain HTML pages) and app.js (Vue apps) share it.
import { LOOK_DEFAULTS } from './look.js';

const room = new URL('../../img/room.svg', import.meta.url).href;
export const BACKGROUNDS = {
    room: {l: 'Room', css: 'url("' + room + '") center / cover'},
    dusk: {l: 'Dusk', css: 'radial-gradient(60% 50% at 80% 10%, #ff9a6a88, transparent 70%), radial-gradient(70% 60% at 10% 90%, #6d5bd0aa, transparent 70%), linear-gradient(160deg, #2b2147, #0f1226)'},
    aurora: {l: 'Aurora', css: 'radial-gradient(60% 50% at 15% 10%, #2dd4bf88, transparent 70%), radial-gradient(55% 55% at 85% 20%, #8b5cf6aa, transparent 70%), radial-gradient(70% 60% at 60% 100%, #ec4899aa, transparent 70%), #0b1226'},
    paper: {l: 'Paper', css: 'radial-gradient(50% 50% at 10% 10%, #fde68a, transparent 65%), radial-gradient(60% 55% at 90% 30%, #a5b4fc, transparent 70%), radial-gradient(60% 60% at 40% 100%, #fbcfe8, transparent 70%), #f5f3ff'},
    theme: {l: 'Theme', css: 'none'},   // lets the page background of rapttor/yii2-themes (or the page's own) show
};
export const DEFAULTS = {scheme: 'dark', bg: 'room', custom: '', accent: '#ff5a36', ...LOOK_DEFAULTS, preset: 'reflective', veil: 28, glass: 26, blur: 20, depth: 55, soft: 55, shine: 100, refract: 60, hi: .35, inset: 0, sat: 185};
