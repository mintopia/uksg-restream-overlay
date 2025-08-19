import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: window.pusherConfig.appKey,
    wsHost: window.pusherConfig.host,
    wsPort: window.pusherConfig.port,
    wssHost: window.pusherConfig.host,
    wssPort: window.pusherConfig.port,
    forceTLS: window.pusherConfig.scheme === 'https',
    enabledTransports: ['ws', 'wss'],
});
