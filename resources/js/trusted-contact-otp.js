
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.tc-laravel-verification').forEach((box) => {
        const sendForm = box.querySelector('.tc-send-otp-form');
        const verifyForm = box.querySelector('.tc-verify-otp-form');
        const sendButton = sendForm?.querySelector('button[type="submit"]');
        const verifyButton = verifyForm?.querySelector('button[type="submit"]');
        const message = box.querySelector('.tc-otp-message');
        const otpArea = box.querySelector('.tc-otp-area');

        function showMessage(text, isError = false) {
            if (!message) return;

            message.textContent = text;
            message.style.color = isError ? '#dc2626' : '#087f83';
        }

        sendForm?.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (sendButton) sendButton.disabled = true;
            showMessage('Generating your test verification code...');

            try {
                const response = await fetch(sendForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN':
                            document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Could not generate verification code.');
                }

                if (otpArea) otpArea.style.display = 'block';

                showMessage(
                    data.message || 'Test code generated. Check your Laravel log.'
                );
            } catch (error) {
                showMessage(error.message || 'Something went wrong.', true);
            } finally {
                if (sendButton) sendButton.disabled = false;
            }
        });

        verifyForm?.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (verifyButton) verifyButton.disabled = true;
            showMessage('Verifying code...');

            try {
                const response = await fetch(verifyForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN':
                            document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: new FormData(verifyForm)
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Verification failed.');
                }

                showMessage(data.message || 'Test verification completed.');

                window.location.reload();
            } catch (error) {
                showMessage(error.message || 'Verification failed.', true);
            } finally {
                if (verifyButton) verifyButton.disabled = false;
            }
        });
    });
});
