import _ from 'lodash';
window._ = _;

import 'bootstrap';

import 'sweetalert2/src/sweetalert2.scss'

// AdminKit (required)
import "../template/js/modules/bootstrap";
import "../template/js/modules/sidebar";
import "../template/js/modules/theme";
import "../template/js/modules/feather";

// Global
import "../template/js/modules/dragula";
import "../template/js/modules/notyf";

// Forms
// import "../template/js/modules/choices";
import "../template/js/modules/flatpickr";
import "../template/js/modules/inputmask";


import 'vue-loading-overlay/dist/vue-loading.css';

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

// import Echo from 'laravel-echo';

// import Pusher from 'pusher-js';
// window.Pusher = Pusher;

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: import.meta.env.VITE_PUSHER_APP_KEY,
//     wsHost: import.meta.env.VITE_PUSHER_HOST ?? `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher.com`,
//     wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
//     wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
//     forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
//     enabledTransports: ['ws', 'wss'],
// });
