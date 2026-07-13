document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('changePasswordForm');
    const status = document.getElementById('passwordStatus');

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (!status) return;

        const formData = new FormData(form);
        status.textContent = 'Updating password...';
        status.className = 'ib-form-status';

        try {
            const response = await fetch('../../backend/cashier/change_password.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const result = await response.json();

            if (result.success) {
                status.textContent = result.message || 'Password updated successfully.';
                status.classList.add('success');
                form.reset();
            } else {
                status.textContent = result.message || 'Unable to update password.';
                status.classList.add('error');
            }
        } catch (error) {
            status.textContent = 'Unable to update password right now.';
            status.classList.add('error');
        }
    });
});