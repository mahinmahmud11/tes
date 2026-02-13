import './bootstrap';
import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';

window.Alpine = Alpine;
Alpine.plugin(persist);
Alpine.start();

// Laravel Echo setup untuk realtime chat
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const useTLS = (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https';
const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY;
const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1';
const customHost = import.meta.env.VITE_PUSHER_HOST;

const echoConfig = {
    broadcaster: 'pusher',
    key: pusherKey,
    cluster: pusherCluster,
    forceTLS: useTLS,
    encrypted: useTLS,
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
    authEndpoint: (typeof window !== 'undefined' && window.location ? window.location.origin : '') + '/broadcasting/auth',
    auth: {
        headers: typeof window !== 'undefined' && document.querySelector('meta[name="csrf-token"]')
            ? { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
            : {},
    },
};

// Hanya set wsHost/wsPort untuk Reverb/Soketi (self-hosted). Pusher.com pakai default (cluster).
if (customHost) {
    echoConfig.wsHost = customHost;
    echoConfig.wsPort = Number(import.meta.env.VITE_PUSHER_PORT) || (useTLS ? 443 : 6001);
    echoConfig.wssPort = Number(import.meta.env.VITE_PUSHER_PORT) || 443;
}

window.Echo = new Echo(echoConfig);
