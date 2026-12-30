// Reusable Admin UI shared shell runtime.
import './vendor/admin-ui/admin-ui.js';

// Load Bootstrap's ESM entry once. Component bridges import from the same
// package entry, so Bootstrap and its data API share one module instance.
import 'bootstrap';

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

    // ID Card generation remains Host-owned. The helper enables the component's
    // download behavior and provides the event hook for a Host generate action.
    if (!window.adminUiDemoIdCard) {
        window.adminUiDemoIdCard = new AdminUiIdCard({ root: document });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeDemoComponents, { once: true });
} else {
    initializeDemoComponents();
}
