
import app, {
    getMessaging,
    getToken,
    isSupported
} from './firebase';

const registrationPage = document.querySelector('[data-push-register]');

if (registrationPage) {
    const enableButton = document.getElementById('enablePushButton');
    const statusMessage = document.getElementById('pushRegistrationStatus');

    enableButton.addEventListener('click', async () => {
        enableButton.disabled = true;
        statusMessage.textContent = 'Setting up notifications...';

        try {
            if (!('serviceWorker' in navigator) || !('Notification' in window)) {
                throw new Error('This browser does not support push notifications.');
            }

            if (!(await isSupported())) {
                throw new Error('Firebase messaging is not supported in this browser.');
            }

            const permission = await Notification.requestPermission();

            if (permission !== 'granted') {
                throw new Error('Notification permission was not granted.');
            }

            const serviceWorkerRegistration =
                await navigator.serviceWorker.register('/firebase-messaging-sw.js');

            const messaging = getMessaging(app);

            const fcmToken = await getToken(messaging, {
                vapidKey: import.meta.env.VITE_FIREBASE_VAPID_KEY,
                serviceWorkerRegistration
            });

            if (!fcmToken) {
                throw new Error('Firebase could not generate a device token.');
            }

            const response = await fetch(
                registrationPage.dataset.registerUrl,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },
                    body: JSON.stringify({
                        fcm_token: fcmToken,
                        device_name: navigator.userAgent.substring(0, 255)
                    })
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Could not register this device.'
                );
            }

            statusMessage.textContent =
                'Success! SafeRoute notifications are enabled on this device.';

            enableButton.textContent = 'Notifications Enabled';

        } catch (error) {
            statusMessage.textContent = error.message;
            enableButton.disabled = false;
        }
    });
}
