import _ from 'lodash';
import axios from 'axios';
import * as bootstrap from 'bootstrap';
import L from 'leaflet';
import '@fortawesome/fontawesome-free/css/all.css';
import 'leaflet/dist/leaflet.css';

window._ = _;
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.bootstrap = bootstrap;
window.L = L;
