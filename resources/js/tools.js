const catalog = document.querySelector('[data-tools-catalog]');

if (catalog) {
    setupCatalog(catalog);
}

function setupCatalog(catalog) {
    const heading = catalog.querySelector('[data-tools-heading]');
    const notice = catalog.querySelector('[data-tools-notice]');
    const state = catalog.querySelector('[data-tools-state]');
    const stateText = catalog.querySelector('[data-tools-state-text]');
    const retry = catalog.querySelector('[data-tools-retry]');
    const results = catalog.querySelector('[data-tools-results]');
    const list = catalog.querySelector('[data-tools-list]');
    const template = catalog.querySelector('[data-tools-row]');
    const tools = new Map();
    const openers = new WeakMap();

    async function loadTools() {
        state.hidden = false;
        stateText.textContent = 'Memuat daftar peralatan…';
        retry.hidden = true;
        results.hidden = true;

        try {
            const response = await fetch(catalog.dataset.listUrl, {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });

            if (response.status === 401) {
                stateText.textContent = 'Sesi berakhir. Masuk kembali untuk melihat peralatan.';
                return;
            }

            if (!response.ok) {
                throw new Error('Daftar peralatan gagal dimuat.');
            }

            const { data } = await response.json();
            tools.clear();
            list.replaceChildren();

            for (const tool of data) {
                tools.set(tool.id, tool);
                const row = template.content.firstElementChild.cloneNode(true);
                row.dataset.toolId = tool.id;
                row.querySelector('[data-tool-code]').textContent = tool.code;
                row.querySelector('[data-tool-name]').textContent = tool.name;
                row.querySelector('[data-tool-category]').textContent = tool.category.name ?? 'Kategori tidak tersedia';

                const status = row.querySelector('[data-tool-status]');
                status.textContent = tool.is_active ? 'Aktif' : 'Nonaktif';
                status.dataset.active = tool.is_active;

                for (const button of row.querySelectorAll('[data-tool-action]')) {
                    const action = button.dataset.toolAction === 'edit' ? 'Edit' : 'Hapus';
                    const label = action + ' peralatan ' + tool.name;
                    button.setAttribute('aria-label', label);
                    button.title = label;
                }

                list.append(row);
            }

            if (tools.size === 0) {
                stateText.textContent = 'Belum ada peralatan.';
                return;
            }

            state.hidden = true;
            results.hidden = false;
        } catch {
            stateText.textContent = 'Daftar peralatan gagal dimuat.';
            retry.hidden = false;
        }
    }

    retry.addEventListener('click', loadTools);

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-tool-action]');

        if (!button) {
            return;
        }

        const tool = tools.get(button.closest('[data-tool-id]').dataset.toolId);
        const dialog = document.getElementById(button.getAttribute('aria-controls'));
        const form = dialog.querySelector('form');

        form.dataset.actionTemplate ??= form.getAttribute('action');
        form.action = form.dataset.actionTemplate.replace('__tool__', encodeURIComponent(tool.id));

        if (button.dataset.toolAction === 'edit') {
            form.elements.code.value = tool.code;
            form.elements.name.value = tool.name;
            form.elements.is_active.value = tool.is_active ? '1' : '0';

            const category = form.elements.category_id;
            category.querySelector('[data-archived-category]')?.remove();
            category.value = tool.category.id;

            if (category.selectedIndex === -1) {
                const option = new Option((tool.category.name ?? 'Kategori lama') + ' (arsip)', tool.category.id);
                option.dataset.archivedCategory = '';
                category.add(option);
                category.value = tool.category.id;
            }
        } else {
            dialog.querySelector('[data-delete-tool-name]').textContent = tool.name;
        }

        openers.set(dialog, button);
        dialog.showModal();
    });

    for (const dialog of catalog.querySelectorAll('dialog')) {
        const form = dialog.querySelector('form');
        const submit = form.querySelector('[type="submit"]');
        const cancel = form.querySelector('[data-dialog-close]');
        const formError = form.querySelector('[data-tool-form-error]');

        dialog.addEventListener('cancel', (event) => {
            if (submit.disabled) {
                event.preventDefault();
            }
        });

        dialog.addEventListener('close', () => {
            clearFormErrors(form);
            openers.get(dialog)?.focus();
            openers.delete(dialog);
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearFormErrors(form);
            submit.disabled = true;
            cancel.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(form),
                });

                if (response.status === 422) {
                    const { errors } = await response.json();
                    showValidationErrors(form, errors);
                    return;
                }

                if (!response.ok) {
                    formError.textContent = {
                        401: 'Sesi berakhir. Masuk kembali dan coba lagi.',
                        403: 'Akun ini tidak memiliki akses untuk mengubah peralatan.',
                        404: 'Peralatan ini sudah tidak tersedia.',
                        419: 'Sesi kedaluwarsa. Muat ulang halaman dan coba lagi.',
                    }[response.status] ?? 'Perubahan gagal disimpan. Coba lagi.';
                    formError.hidden = false;
                    return;
                }

                const { message } = await response.json();
                openers.delete(dialog);
                dialog.close();
                form.reset();
                notice.textContent = message;
                notice.hidden = false;
                await loadTools();
                heading.focus();
            } catch {
                formError.textContent = 'Koneksi gagal. Periksa daftar sebelum mencoba lagi.';
                formError.hidden = false;
            } finally {
                submit.disabled = false;
                cancel.disabled = false;
            }
        });
    }

    loadTools();
}

function clearFormErrors(form) {
    for (const message of form.querySelectorAll('[data-error-for], [data-tool-form-error]')) {
        message.hidden = true;
        message.textContent = '';
    }

    for (const field of form.querySelectorAll('[aria-invalid]')) {
        field.removeAttribute('aria-invalid');
    }
}

function showValidationErrors(form, errors) {
    let firstInvalid;

    for (const message of form.querySelectorAll('[data-error-for]')) {
        const fieldName = message.dataset.errorFor;
        const error = errors[fieldName]?.[0];

        if (error) {
            const field = form.elements.namedItem(fieldName);
            field.setAttribute('aria-invalid', 'true');
            message.textContent = error;
            message.hidden = false;
            firstInvalid ??= field;
        }
    }

    firstInvalid?.focus();
}
