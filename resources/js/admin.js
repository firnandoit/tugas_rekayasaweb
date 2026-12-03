const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function toast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const el = document.createElement('div');
    el.className =
        'pointer-events-auto rounded-lg px-4 py-3 text-sm font-medium text-white shadow-lg transition ' +
        (type === 'error' ? 'bg-red-600' : 'bg-brand-600');
    el.textContent = message;
    container.appendChild(el);

    setTimeout(() => {
        el.classList.add('opacity-0');
        setTimeout(() => el.remove(), 300);
    }, 3500);
}

window.toast = toast;

window.closeModal = function () {
    const root = document.getElementById('modal-root');
    if (root) root.innerHTML = '';
    document.body.classList.remove('overflow-hidden');

    if (window.tinymce) {
        window.tinymce.remove('#modal-root textarea.richtext');
    }
};

document.addEventListener('keydown', (event) => {
    const root = document.getElementById('modal-root');
    if (event.key === 'Escape' && root && root.innerHTML.trim() !== '') {
        window.closeModal();
    }
});

window.initRichText = function (scope = document) {
    if (!window.tinymce) return;

    scope.querySelectorAll('textarea.richtext').forEach((el) => {
        if (el.dataset.tinymceReady) return;
        el.dataset.tinymceReady = '1';

        window.tinymce.init({
            target: el,
            menubar: false,
            height: 320,
            plugins: 'lists link image table code',
            toolbar: 'undo redo | bold italic underline | bullist numlist | link image table | code',
            branding: false,
            promotion: false,
            images_upload_handler: (blobInfo) =>
                new Promise((resolve, reject) => {
                    const form = new FormData();
                    form.append('file', blobInfo.blob(), blobInfo.filename());

                    fetch('/admin/upload/image', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken(), Accept: 'application/json' },
                        body: form,
                    })
                        .then((response) => response.json())
                        .then((data) => (data.location ? resolve(data.location) : reject('Gagal mengunggah gambar')))
                        .catch(() => reject('Gagal mengunggah gambar'));
                }),
        });
    });
};

window.openModal = async function (url) {
    const root = document.getElementById('modal-root');
    if (!root) return;

    root.innerHTML = `
        <div class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-gray-900/60"></div>
            <div class="relative rounded-xl bg-white px-8 py-6 text-sm text-gray-500 shadow-xl">Memuat data&hellip;</div>
        </div>`;

    try {
        const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!response.ok) throw new Error('Gagal memuat formulir.');

        root.innerHTML = await response.text();
        document.body.classList.add('overflow-hidden');
        window.initRichText(root);

        const firstInput = root.querySelector('input:not([type=hidden]):not([type=file]), textarea, select');
        if (firstInput) firstInput.focus();
    } catch (error) {
        root.innerHTML = '';
        toast(error.message, 'error');
    }
};

function clearErrors(form) {
    form.querySelectorAll('[data-error]').forEach((el) => el.remove());
    form.querySelectorAll('.input, .border-red-500').forEach((el) => el.classList.remove('border-red-500'));
}

function showErrors(form, errors) {
    Object.entries(errors).forEach(([name, messages]) => {
        const input = form.querySelector(`[name="${name}"]`);
        if (!input) return;

        input.classList.add('border-red-500');

        const error = document.createElement('p');
        error.dataset.error = '1';
        error.className = 'mt-1 text-xs font-medium text-red-600';
        error.textContent = messages[0];
        input.insertAdjacentElement('afterend', error);
    });
}

async function refreshTable() {
    const wrapper = document.getElementById('crud-table');
    if (!wrapper) return;

    const url = new URL(window.location.href);
    url.searchParams.set('partial', '1');

    const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    if (response.ok) {
        wrapper.innerHTML = await response.text();
    }
}

document.addEventListener('click', (event) => {
    const itemDelete = event.target.closest('[data-item-delete-url]');
    if (itemDelete) {
        event.preventDefault();
        if (!window.confirm('Hapus item galeri ini?')) return;

        fetch(itemDelete.dataset.itemDeleteUrl, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken(),
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .then(async (response) => {
                const data = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(data.message || 'Gagal menghapus item.');
                toast(data.message || 'Item dihapus.');
                window.openModal(itemDelete.dataset.refreshUrl);
            })
            .catch((error) => toast(error.message, 'error'));
        return;
    }

    const opener = event.target.closest('[data-modal-url]');
    if (opener) {
        event.preventDefault();
        window.openModal(opener.dataset.modalUrl);
        return;
    }

    const deleter = event.target.closest('[data-delete-url]');
    if (deleter) {
        event.preventDefault();
        if (!window.confirm(deleter.dataset.confirm || 'Hapus data ini? Tindakan tidak dapat dibatalkan.')) return;

        fetch(deleter.dataset.deleteUrl, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken(),
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .then(async (response) => {
                const data = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(data.message || 'Gagal menghapus data.');

                toast(data.message || 'Data berhasil dihapus.');
                refreshTable();
            })
            .catch((error) => toast(error.message, 'error'));
    }
});

document.addEventListener('submit', async (event) => {
    const itemsForm = event.target.closest('[data-items-form]');
    if (itemsForm) {
        event.preventDefault();
        clearErrors(itemsForm);

        const button = itemsForm.querySelector('[type="submit"]');
        if (button) button.disabled = true;

        try {
            const response = await fetch(itemsForm.action, {
                method: 'POST',
                body: new FormData(itemsForm),
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken(),
                },
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                if (data.errors) showErrors(itemsForm, data.errors);
                throw new Error(data.message || 'Gagal menambahkan item.');
            }

            toast(data.message || 'Item berhasil ditambahkan.');
            window.openModal(itemsForm.dataset.refreshUrl);
        } catch (error) {
            toast(error.message, 'error');
        } finally {
            if (button) button.disabled = false;
        }
        return;
    }

    const searchForm = event.target.closest('[data-table-search]');
    if (searchForm) {
        event.preventDefault();

        const url = new URL(searchForm.action);
        new URLSearchParams(new FormData(searchForm)).forEach((value, key) => {
            if (value !== '') url.searchParams.set(key, value);
        });
        url.searchParams.set('partial', '1');

        const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (response.ok) {
            document.getElementById('crud-table').innerHTML = await response.text();
            const visible = new URL(searchForm.action);
            new URLSearchParams(new FormData(searchForm)).forEach((value, key) => {
                if (value !== '') visible.searchParams.set(key, value);
            });
            history.replaceState({}, '', visible);

            document.querySelectorAll('[data-query-link]').forEach((link) => {
                link.href = link.dataset.queryLink + visible.search;
            });
        }
        return;
    }

    const form = event.target.closest('[data-crud-form]');
    if (!form) return;

    event.preventDefault();
    clearErrors(form);

    const submit = form.querySelector('[type="submit"]');
    const original = submit?.textContent;
    if (submit) {
        submit.disabled = true;
        submit.textContent = 'Menyimpan…';
    }

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken(),
            },
        });

        const data = await response.json().catch(() => ({}));

        if (response.status === 422) {
            showErrors(form, data.errors || {});
            toast('Periksa kembali isian formulir.', 'error');
            return;
        }

        if (!response.ok) throw new Error(data.message || 'Gagal menyimpan data.');

        window.closeModal();
        toast(data.message || 'Data berhasil disimpan.');

        if (form.dataset.reloadOnSuccess !== undefined) {
            window.location.reload();
            return;
        }

        refreshTable();
    } catch (error) {
        toast(error.message, 'error');
    } finally {
        if (submit) {
            submit.disabled = false;
            submit.textContent = original;
        }
    }
});

document.addEventListener('change', (event) => {
    const input = event.target.closest('[data-image-input]');
    if (!input || !input.files || !input.files[0]) return;

    const preview = input.closest('[data-image-field]')?.querySelector('[data-image-preview]');
    if (!preview) return;

    preview.src = URL.createObjectURL(input.files[0]);
    preview.classList.remove('hidden');
});

/* ------------------------------------------------------------------
 | SPA-like admin navigation
 | Sidebar and admin content links swap only #admin-content instead of
 | reloading the whole page. Falls back to a normal visit on any error.
 * ------------------------------------------------------------------ */

let spaBusy = false;

function spaProgressStart() {
    const bar = document.getElementById('spa-progress');
    if (!bar) return;

    const fill = bar.firstElementChild;
    bar.classList.remove('opacity-0');
    fill.style.width = '10%';
    requestAnimationFrame(() => {
        fill.style.width = '75%';
    });
}

function spaProgressDone() {
    const bar = document.getElementById('spa-progress');
    if (!bar) return;

    const fill = bar.firstElementChild;
    fill.style.width = '100%';
    window.setTimeout(() => {
        bar.classList.add('opacity-0');
        window.setTimeout(() => {
            fill.style.width = '0';
        }, 250);
    }, 180);
}

function spaUpdateNav(pathname) {
    document.querySelectorAll('[data-spa-link][data-nav-path]').forEach((link) => {
        const path = link.dataset.navPath;
        const exact = link.hasAttribute('data-nav-exact');
        const active = exact ? pathname === path : pathname === path || pathname.startsWith(path + '/');

        const activeClass = (link.dataset.activeClass || '').split(' ').filter(Boolean);
        const inactiveClass = (link.dataset.inactiveClass || '').split(' ').filter(Boolean);

        link.classList.remove(...activeClass, ...inactiveClass);
        link.classList.add(...(active ? activeClass : inactiveClass));

        if (active) {
            link.setAttribute('aria-current', 'page');
        } else {
            link.removeAttribute('aria-current');
        }
    });
}

async function spaNavigate(url, push = true) {
    const main = document.getElementById('admin-content');
    if (!main || spaBusy) return;

    spaBusy = true;
    spaProgressStart();

    try {
        const response = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
            redirect: 'follow',
        });

        // Redirected to login, forbidden, or server error: do a real visit.
        if (!response.ok || response.redirected) {
            window.location.href = response.url || url;
            return;
        }

        const html = await response.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const next = doc.getElementById('admin-content');

        if (!next) {
            window.location.href = url;
            return;
        }

        window.closeModal();
        main.innerHTML = next.innerHTML;

        const nextTitle = doc.getElementById('page-title');
        const nextSubtitle = doc.getElementById('page-subtitle');
        const title = document.getElementById('page-title');
        const subtitle = document.getElementById('page-subtitle');

        if (nextTitle && title) title.textContent = nextTitle.textContent;
        if (nextSubtitle && subtitle) subtitle.textContent = nextSubtitle.textContent;
        if (doc.title) document.title = doc.title;

        if (push) {
            history.pushState({ spa: true }, '', url);
        }

        spaUpdateNav(new URL(url, window.location.origin).pathname);
        window.scrollTo(0, 0);

        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
            window.Alpine.initTree(main);
        }
        window.initRichText(main);
    } catch (error) {
        window.location.href = url;
    } finally {
        spaBusy = false;
        spaProgressDone();
    }
}

document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    const link = event.target.closest('a[href]');
    if (!link) return;
    if (link.hasAttribute('download') || link.hasAttribute('data-no-spa')) return;
    if (link.target && link.target !== '_self') return;

    const isSidebarLink = link.hasAttribute('data-spa-link');
    const isContentLink = !!link.closest('#admin-content');
    if (!isSidebarLink && !isContentLink) return;

    const url = new URL(link.href, window.location.origin);
    const adminBase = document.body.dataset.adminBase || '/admin';

    if (url.origin !== window.location.origin) return;
    if (url.pathname !== adminBase && !url.pathname.startsWith(adminBase + '/')) return;

    // Same-page anchors should still scroll normally.
    if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return;

    event.preventDefault();

    if (url.pathname === window.location.pathname && url.search === window.location.search) {
        window.scrollTo(0, 0);
        return;
    }

    spaNavigate(url.href);
});

if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}
history.replaceState({ spa: true }, '', window.location.href);

window.addEventListener('popstate', () => {
    spaNavigate(window.location.href, false);
});
