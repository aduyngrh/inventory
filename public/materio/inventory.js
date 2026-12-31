const setupDialog = (dialog, opener) => {
    if (dialog.dataset.bound === '1') {
        return;
    }
    dialog.dataset.bound = '1';

    if (dialog.id.startsWith('edit-item-')) {
        const categoryInput = dialog.querySelector('select[name="category_id"]');
        const newCategoryInput = dialog.querySelector('input[name="new_category"]');
        newCategoryInput?.addEventListener('input', () => {
            if (newCategoryInput.value.trim() !== '') {
                categoryInput.value = '';
            }
        });
        categoryInput?.addEventListener('change', () => {
            if (categoryInput.value !== '') {
                newCategoryInput.value = '';
            }
        });
    }

    dialog.addEventListener('close', () => {
        dialog.querySelector('form')?.reset();
        opener?.focus();
    });
};

document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-open-item]');

    if (opener) {
        const dialog = document.getElementById(opener.dataset.openItem);
        setupDialog(dialog, opener);
        dialog.showModal();
        return;
    }

    const closer = event.target.closest('[data-close-item]');

    if (closer) {
        closer.closest('dialog')?.close();
    }
});

document.addEventListener('toggle', (event) => {
    const dialog = event.target;

    if (dialog instanceof HTMLDialogElement && dialog.open && dialog.dataset.bound !== '1') {
        setupDialog(dialog, null);
    }
}, true);

document.querySelectorAll('dialog[data-reopen]').forEach((dialog) => dialog.showModal());

document.querySelectorAll('.inventory-toast').forEach((toast) => {
    const timeout = window.setTimeout(() => toast.remove(), 5000);
    toast.querySelector('[data-close-toast]')?.addEventListener('click', () => {
        window.clearTimeout(timeout);
        toast.remove();
    });
});

const searchForm = document.querySelector('#item-search');
const searchInput = document.querySelector('#q');
const searchStatus = document.querySelector('#search-status');
const resultsArea = document.querySelector('#inventory-results');

if (searchForm && searchInput && searchStatus && resultsArea) {
    let searchTimer;

    searchInput.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        const query = searchInput.value.trim();

        searchTimer = window.setTimeout(async () => {
            const target = document.querySelector('#inventory-results');
            target?.classList.add('inventory-searching');
            searchStatus.textContent = query.length >= 2 ? 'Mencari…' : '';

            try {
                const url = query.length >= 2
                    ? `${searchForm.action}?q=${encodeURIComponent(query)}`
                    : searchForm.action;
                const response = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    throw new Error('Pencarian gagal');
                }

                const html = await response.text();
                const parsed = new DOMParser().parseFromString(html, 'text/html');
                const updatedResults = parsed.querySelector('#inventory-results');

                if (!updatedResults) {
                    throw new Error('Hasil pencarian tidak ditemukan');
                }

                document.querySelector('#inventory-results')?.replaceWith(updatedResults);
                if (query.length >= 2) {
                    searchStatus.textContent = `Hasil untuk “${query}”`;
                } else {
                    searchStatus.textContent = '';
                }
            } catch (error) {
                searchStatus.textContent = 'Pencarian gagal. Coba lagi.';
            } finally {
                document.querySelector('#inventory-results')?.classList.remove('inventory-searching');
            }
        }, 350);
    });
}
