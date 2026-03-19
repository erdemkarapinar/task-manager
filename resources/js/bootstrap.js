import Echo from 'laravel-echo';

window.Echo = new Echo({
    broadcaster:'reverb',
    host: window.location.hostname + ':6001'
});

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
