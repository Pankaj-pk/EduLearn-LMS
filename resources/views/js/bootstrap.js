import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Pusher Configuration
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: 'b58b7e90e7640c4afdda',
    cluster: 'ap2',
    forceTLS: true,
    // 🔥 FIX: use APP_URL (injected from layout) instead of a hardcoded root path,
    // so this works correctly when the app is deployed inside a subfolder like /my-lms/public
    authEndpoint: (window.APP_URL || '') + '/broadcasting/auth',
    auth: {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    }
});

console.log('✅ Echo initialized with Pusher, authEndpoint:', window.Echo.options.authEndpoint);