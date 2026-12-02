const disclosure = document.querySelector('[data-vehicle-share]');

if (disclosure) {
    const summary = disclosure.querySelector('summary');
    const link = disclosure.querySelector('input');
    const copy = disclosure.querySelector('[data-copy-link]');
    const status = disclosure.querySelector('[role="status"]');
    const data = { title: disclosure.dataset.title, url: link.value };
    let sharing = false;

    summary.addEventListener('click', async (event) => {
        if (disclosure.open || !navigator.share || (navigator.canShare && !navigator.canShare(data))) {
            return;
        }

        event.preventDefault();
        if (sharing) {
            return;
        }

        sharing = true;
        try {
            await navigator.share(data);
        } catch (error) {
            if (error.name !== 'AbortError') {
                disclosure.open = true;
            }
        } finally {
            sharing = false;
        }
    });

    disclosure.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && disclosure.open) {
            disclosure.open = false;
            summary.focus();
        }
    });

    copy.hidden = false;
    copy.addEventListener('click', async () => {
        status.textContent = '';
        try {
            await navigator.clipboard.writeText(data.url);
            status.textContent = 'Link copied.';
        } catch {
            link.focus();
            link.select();
            status.textContent = 'Copy the selected link manually.';
        }
    });
}
