// bootstrap.js

import axios from 'axios';
import { Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';

// ------------------------------------------------------
// Axios setup
// ------------------------------------------------------
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Attach CSRF token from <meta> tag
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('⚠️ CSRF token not found in <meta> tag!');
}

// ------------------------------------------------------
// Livewire error handler (fix 419 without reload loop)
// ------------------------------------------------------
Livewire.onError(status => {
    if (status === 419) {
        console.warn('⚠️ Livewire CSRF token expired. Refreshing...');

        // Fetch fresh token
        return axios
            .get('/csrf-token')
            .then(res => {
                const newToken = res.data.token;
                document
                    .head
                    .querySelector('meta[name="csrf-token"]')
                    .setAttribute('content', newToken);

                window.axios.defaults.headers.common['X-CSRF-TOKEN'] = newToken;
                console.log('✅ CSRF token refreshed');
            })
            .catch(() => {
                console.error('❌ Failed to refresh token, reloading...');
                window.location.reload();
            });
    }
});

// ------------------------------------------------------
// Helper for subscribing to tenant cart updates
// ------------------------------------------------------
class CartChannel {
    constructor(echo) {
        this.echo = echo;
    }

    listenForUpdates(tenantId, callback) {
        if (!tenantId) {
            console.error('❌ Tenant ID is missing for cart updates!');
            return;
        }

        const channelName = `tenant.${tenantId}.cart`;
        console.log(`📡 Subscribing to ${channelName}...`);

        this.echo
            .private(channelName)
            .listen('.cart.updated', eventPayload => {
                console.log('🛒 Cart updated event received:', eventPayload);
                if (typeof callback === 'function') {
                    callback(eventPayload);
                }
            });
    }
}

window.CartChannel = CartChannel;
// window.cartChannel = new CartChannel(window.Echo);

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';