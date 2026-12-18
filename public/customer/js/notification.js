function urlBase64ToUint8Array(base64String) {

    const padding = '='.repeat(
        (4 - base64String.length % 4) % 4
    );

    const base64 = (base64String + padding)
        .replace(/-/g, '+')
        .replace(/_/g, '/');

    const rawData = window.atob(base64);

    return Uint8Array.from(
        [...rawData].map(char => char.charCodeAt(0))
    );

}


document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('enableNotification');

    if (!button) {
        return;
    }

    button.addEventListener('click', async function () {

        button.disabled = true;

        try {

            // Browser Support စစ်မယ်
            if (
                !('serviceWorker' in navigator) ||
                !('PushManager' in window)
            ) {
                alert('Your browser does not support notifications.');
                return;
            }

            // Permission တောင်းမယ်
            const permission = await Notification.requestPermission();

            if (permission !== 'granted') {
                alert('Notification permission denied.');
                return;
            }

            // Service Worker Register
            const registration = await navigator.serviceWorker.register('/sw.js');

            await navigator.serviceWorker.ready;

            // Subscription ရှိပြီးသားလား စစ်မယ်
            let subscription = await registration.pushManager.getSubscription();

            // Subscription မရှိသေးရင် အသစ်လုပ်မယ်
            if (!subscription) {

                subscription = await registration.pushManager.subscribe({

                    userVisibleOnly: true,

                    applicationServerKey: urlBase64ToUint8Array(
                        window.VAPID_PUBLIC_KEY
                    )

                });

            }

            // Subscription Laravel ဆီ ပို့မယ်
            const response = await fetch('/push-subscription', {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',

                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content
                },

                body: JSON.stringify(subscription)

            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Subscription failed'
                );
            }

            alert('Notifications enabled successfully! 🔔');

        } catch (error) {

            console.error(error);

            alert('Failed to enable notifications.');

        } finally {

            button.disabled = false;

        }

    });

});