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
});