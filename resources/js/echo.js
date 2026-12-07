import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

const key = import.meta.env.VITE_REVERB_APP_KEY;
const configuredHost = import.meta.env.VITE_REVERB_HOST;
const localHosts = ['localhost', '127.0.0.1', '::1'];
const isRemotePage = !localHosts.includes(window.location.hostname);
const host = !configuredHost || (localHosts.includes(configuredHost) && isRemotePage)
    ? window.location.hostname
    : configuredHost;
const forceTLS = window.location.protocol === 'https:'
    || import.meta.env.VITE_REVERB_SCHEME === 'https';

if (key && host) {
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key,
        wsHost: host,
        wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
        wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
        forceTLS,
        enabledTransports: ['ws', 'wss'],
    });
}
