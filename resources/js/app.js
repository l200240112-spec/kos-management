// Menonaktifkan tombol submit saat form dikirim untuk mencegah klik ganda.
document.addEventListener('submit', function (event) {
    if (event.defaultPrevented) {
        return;
    }

    const form = event.target;

    form.querySelectorAll('button[type="submit"]').forEach(function (button) {
        button.disabled = true;

        if (button.dataset.loadingText) {
            button.textContent = button.dataset.loadingText;
        }
    });
});

let modalTrigger = null;

// Membuka modal dan mengisi gambar, data, serta action form dari tombol pemicu.
function openModal(id, trigger) {
    const modal = document.getElementById(id);

    if (!modal) {
        return;
    }

    modalTrigger = trigger;

    const image = modal.querySelector('[data-modal-image]');
    const forms = modal.querySelectorAll('[data-modal-form]');

    if (image) {
        image.src = trigger.dataset.bukti || '';
    }

    forms.forEach(function (form) {
        form.action = trigger.dataset.action || '';
    });

    const fields = {
        '[data-modal-nama]': trigger.dataset.nama,
        '[data-modal-kamar]': trigger.dataset.kamar,
        '[data-modal-periode]': trigger.dataset.periode,
        '[data-modal-nominal]': trigger.dataset.nominal,
    };

    Object.entries(fields).forEach(function ([selector, value]) {
        const target = modal.querySelector(selector);

        if (target) {
            target.textContent = value || '';
        }
    });

    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');

    const focusTarget = modal.querySelector('[data-modal-close]');

    if (focusTarget) {
        focusTarget.focus();
    }
}

// Menutup modal, memulihkan scroll, dan mengembalikan fokus ke tombol pemicu.
function closeModal(modal) {
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');

    if (modalTrigger) {
        modalTrigger.focus();
        modalTrigger = null;
    }
}

// Menangani klik tombol pembuka dan penutup modal.
document.addEventListener('click', function (event) {
    const opener = event.target.closest('[data-modal-open]');

    if (opener) {
        event.preventDefault();
        openModal(opener.dataset.modalOpen, opener);

        return;
    }

    const closer = event.target.closest('[data-modal-close]');

    if (closer) {
        const modal = closer.closest('[data-modal]');

        if (modal) {
            closeModal(modal);
        }
    }
});

// Menangani Escape untuk menutup modal dan Tab untuk menjaga fokus di dalam modal.
document.addEventListener('keydown', function (event) {
    const modal = document.querySelector('[data-modal]:not(.hidden)');

    if (!modal) {
        return;
    }

    if (event.key === 'Escape') {
        event.preventDefault();
        closeModal(modal);

        return;
    }

    if (event.key !== 'Tab') {
        return;
    }

    const focusable = Array.from(modal.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])'));

    if (focusable.length === 0) {
        return;
    }

    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
});

// Menampilkan pratinjau gambar saat input file berubah.
document.addEventListener('change', function (event) {
    const input = event.target;

    if (!(input instanceof HTMLInputElement) || input.type !== 'file') {
        return;
    }

    const targetId = input.dataset.previewTarget;
    const preview = targetId ? document.getElementById(targetId) : null;

    if (!preview) {
        return;
    }

    const file = input.files && input.files[0];

    if (!file || !file.type.startsWith('image/')) {
        preview.removeAttribute('src');
        preview.classList.add('hidden');

        return;
    }

    const reader = new FileReader();

    reader.onload = function (loadEvent) {
        preview.src = loadEvent.target.result;
        preview.classList.remove('hidden');
    };

    reader.readAsDataURL(file);
});
