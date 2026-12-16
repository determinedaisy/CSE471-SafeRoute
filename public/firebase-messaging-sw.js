importScripts('https://www.gstatic.com/firebasejs/13.4.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/13.4.0/firebase-messaging-compat.js');

firebase.initializeApp({
    apiKey: "AIzaSyA0kLDP-WtGWs5lBqoaqzbznGtfYMbAxX0",
    authDomain: "saferoute-50e90.firebaseapp.com",
    projectId: "saferoute-50e90",
    storageBucket: "saferoute-50e90.firebasestorage.app",
    messagingSenderId: "36303879390",
    appId: "1:36303879390:web:5374ea046d7bd10661964f"
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage((payload) => {
    const title = payload.notification?.title || 'SafeRoute SOS Alert';

    const options = {
        body: payload.notification?.body || 'A trusted contact has sent an SOS alert.',
        icon: '/favicon.ico',
        data: payload.data || {}
    };

    self.registration.showNotification(title, options);
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    event.waitUntil(
        clients.openWindow('/')
    );
});