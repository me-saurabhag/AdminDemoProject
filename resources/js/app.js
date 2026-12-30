// Reusable Admin UI shared shell runtime.
import './vendor/admin-ui/admin-ui.js';

// Load Bootstrap's ESM entry once. Component bridges import from the same
// package entry, so Bootstrap and its data API share one module instance.
import 'bootstrap';

// Global dialog controllers exposed by the framework.
import './vendor/admin-ui/dialogs/OtpManager.js';
import './vendor/admin-ui/dialogs/StatusDialog.js';

// Shared component modules used by the Playground previews.
import './vendor/admin-ui/components/DatePicker.js';
import './vendor/admin-ui/components/Offcanvas.js';
import AdminUiIdCard from './vendor/admin-ui/components/IdCard.js';
import PinInput from './vendor/admin-ui/inputs/PinInput.js';

// Playground interactions.
import './playground.js';

function initializeDemoComponents() {
    document.querySelectorAll('[data-rai-pin-input]').forEach((container) => {
        if (container.dataset.raiPinInputInitialized === 'true') return;

        new PinInput(container);
        container.dataset.raiPinInputInitialized = 'true';
    });

    // ID Card download behavior is wired here. Generation remains inactive until
    // the Host supplies an onGenerate callback backed by its own application flow.
    if (!window.adminUiDemoIdCard) {
        window.adminUiDemoIdCard = new AdminUiIdCard({ root: document });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeDemoComponents, { once: true });
} else {
    initializeDemoComponents();
}
