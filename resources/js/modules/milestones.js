// History prints: each print opens its milestone in a pop-up that fills the picture box.
// Previous / next step through the milestones; close, Escape or a click outside returns to the prints.
export function initMilestones() {
    document.querySelectorAll('[data-milestones]').forEach((root) => {
        const cards = [...root.querySelectorAll('[data-ms-open]')];
        const ids = cards.map((card) => card.dataset.msOpen);
        let current = null;
        let opener = null;

        const panel = (id) => root.querySelector(`[data-ms-panel="${id}"]`);

        const show = (id, focusSelector = '[data-ms-close]') => {
            root.querySelectorAll('[data-ms-panel]').forEach((p) => {
                const on = p.dataset.msPanel === id;
                p.hidden = !on;
                p.classList.toggle('is-open', on);
            });
            cards.forEach((card) => card.setAttribute('aria-expanded', String(card.dataset.msOpen === id)));
            root.classList.toggle('has-panel', Boolean(id));
            current = id;
            if (id) panel(id).querySelector(focusSelector)?.focus({ preventScroll: true });
        };

        const close = () => {
            if (!current) return;
            show(null);
            opener?.focus({ preventScroll: true });
        };

        cards.forEach((card) => card.addEventListener('click', () => {
            opener = card;
            show(card.dataset.msOpen);
        }));

        root.addEventListener('click', (event) => {
            if (event.target.closest('[data-ms-close]')) {
                close();
                return;
            }
            const step = event.target.closest('[data-ms-step]');
            if (step && current) {
                const dir = Number(step.dataset.msStep);
                const next = ids[(ids.indexOf(current) + dir + ids.length) % ids.length];
                opener = cards[ids.indexOf(next)];
                show(next, `[data-ms-step="${dir}"]`);
                return;
            }
            // A click on the box around the pop-up closes it.
            if (current && !event.target.closest('[data-ms-panel], [data-ms-open]')) close();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') close();
        });
    });
}
