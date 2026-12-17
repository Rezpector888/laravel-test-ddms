import './tools.js';

for (const container of document.querySelectorAll('[data-form-dialog]')) {
    const dialog = container.querySelector('dialog');
    const trigger = container.querySelector('[data-dialog-open]');
    const cancel = dialog.querySelector('[data-dialog-close]');

    trigger?.addEventListener('click', () => dialog.showModal());
    cancel.addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => trigger?.focus());

    if (dialog.hasAttribute('data-open-on-load')) {
        dialog.showModal();
    }
}
