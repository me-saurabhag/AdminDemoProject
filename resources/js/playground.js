document.addEventListener('DOMContentLoaded', () => {
    const search = document.querySelector('#component-search');
    const cards = [...document.querySelectorAll('[data-component-card]')];
    const groups = [...document.querySelectorAll('[data-component-group]')];
    const empty = document.querySelector('#component-empty');

    const filter = () => {
        const query = (search?.value || '').trim().toLowerCase();
        cards.forEach((card) => {
            card.hidden = query !== '' && !card.dataset.search.includes(query);
        });
        groups.forEach((group) => {
            group.hidden = !group.querySelector('[data-component-card]:not([hidden])');
        });
        if (empty) empty.hidden = cards.some((card) => !card.hidden);
    };

    search?.addEventListener('input', filter);

    document.addEventListener('keydown', (event) => {
        if (event.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) {
            event.preventDefault();
            search?.focus();
        }
    });

    document.querySelectorAll('[data-copy-target]').forEach((button) => {
        button.addEventListener('click', async () => {
            const target = document.getElementById(button.dataset.copyTarget);
            if (!target) return;
            try {
                await navigator.clipboard.writeText(target.textContent);
                const original = button.textContent;
                button.textContent = 'Copied';
                window.setTimeout(() => { button.textContent = original; }, 1400);
            } catch {
                button.textContent = 'Select code to copy';
            }
        });
    });

    document.addEventListener('click', (event) => {
        const remove = event.target.closest('[data-rai-tag-remove]');
        if (remove) remove.closest('.rai-tag')?.remove();
    });
    document.addEventListener('click', (event) => {
        const otpTrigger = event.target.closest('[data-playground-open-otp]');
        if (otpTrigger) {
            const OtpManager = window.AdminUiOtpManager;
            if (!OtpManager) {
                window.alert('OTP controller is not available. Publish the admin-ui-core assets and rebuild Vite assets.');
                return;
            }

            try {
                const manager = window.playgroundOtpManager || new OtpManager({ otpLength: 6, timer: 8 });
                window.playgroundOtpManager = manager;
                manager.open({
                    title: 'Demo OTP verification',
                    subtitle: 'Enter any 6 digits to inspect the dialog',
                    mobile: '+91 98765 43210',
                    timer: 8,
                    onVerify: async () => {},
                    onResend: async () => {},
                    onError: (message) => window.alert(message),
                });
            } catch (error) {
                window.alert(error.message);
            }
            return;
        }

        const statusTrigger = event.target.closest('[data-playground-status]');
        if (statusTrigger) {
            const StatusDialog = window.AdminUiStatusDialog;
            if (!StatusDialog) {
                window.alert('Status dialog controller is not available. Publish the admin-ui-core assets and rebuild Vite assets.');
                return;
            }
            const type = statusTrigger.dataset.playgroundStatus;
            const examples = {
                success: { title: 'Changes saved', message: 'The demo status dialog is working.' },
                failed: { title: 'Example failure', message: 'This is a presentation-only failure state.' },
                warning: { title: 'Confirm action', message: 'This warning dialog demonstrates its secondary action.', onYes: () => {}, onCancel: () => {} },
                pending: { title: 'Request pending', message: 'This is a presentation-only pending state.' },
                location: { title: 'Location permission', message: 'This is a presentation-only location state.' },
            };
            StatusDialog[type]?.(examples[type]);
        }
    });

});