import * as bootstrap from 'bootstrap';
import '@fortawesome/fontawesome-free/css/all.css';
import { initMaps } from './map';
import { initUi } from './ui';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    initUi();
    initMaps();
});
