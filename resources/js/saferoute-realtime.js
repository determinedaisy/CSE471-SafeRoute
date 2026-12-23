import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// app.js/bootstrap.js or change their broadcasting configuration.
window.Pusher = Pusher;
window.SafeRouteRealtime = {
    subscribe({ config, channel, authEndpoint, token, onChange, onState }) {
        if (!config.key || !config.enabled) {
            onState('unavailable');
            return null;
        }
        const secure = (config.scheme || location.protocol.replace(':', '')) === 'https';
        const port = Number(config.port || (secure ? 443 : 8080));
        const echo = new Echo({
            broadcaster: 'reverb',
            key: config.key,
            wsHost: config.host || location.hostname,
            wsPort: port,
            wssPort: port,
            forceTLS: secure,
            enabledTransports: ['ws', 'wss'],
            disableStats: true,
            authEndpoint,
            auth: { headers: { Accept: 'application/json', ...(token ? {Authorization: 'Bearer ' + token} : {}) } },
        });
        const pusher = echo.connector.pusher;
        pusher.connection.bind('state_change', ({current}) => {
            onState(current === 'connected' ? 'subscribing' : current);
        });
        echo.private(channel)
            .listen('.trip.changed', onChange)
            .subscribed(() => {
                onState('live');
                // Fetch on subscription as well as events to recover missed
                // changes while a browser was offline.
                onChange();
            })
            .error(() => {
                onState('subscription_failed');
                onChange(); // e.g. a tracking token expired before reconnection
            });
        onState(pusher.connection.state === 'connected' ? 'subscribing' : pusher.connection.state);
        return { disconnect: () => echo.disconnect() };
    },
};
