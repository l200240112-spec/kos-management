document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || form.dataset.submitted === 'true') {
        return;
    }

    const button = form.querySelector('[data-loading-text]');

    if (!button) {
        return;
    }

    form.dataset.submitted = 'true';
    button.disabled = true;
    button.textContent = button.dataset.loadingText;
});

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-modal-target]');

    if (!trigger) {
        return;
    }

    const dialog = document.getElementById(trigger.dataset.modalTarget);

    if (dialog) {
        dialog.showModal();
    }
});

document.addEventListener('change', (event) => {
    const input = event.target.closest('input[type="file"][data-preview]');

    if (!input) {
        return;
    }

    const image = document.getElementById(input.dataset.preview);
    const label = input.dataset.previewLabel ? document.getElementById(input.dataset.previewLabel) : null;
    const file = input.files && input.files[0];

    if (!file || !image) {
        return;
    }

    image.src = URL.createObjectURL(file);
    image.classList.remove('hidden');

    if (label) {
        label.textContent = file.name;
    }
});

function saringPenghuni() {
    const kamar = document.querySelector('[data-filter-kamar]');
    const penghuni = document.querySelector('[data-filter-penghuni]');

    if (!kamar || !penghuni) {
        return;
    }

    const kamarId = kamar.value;
    let terpilih = false;

    [...penghuni.options].forEach((option) => {
        if (option.value === '') {
            option.hidden = kamarId !== '';
            option.disabled = kamarId !== '';
            return;
        }

        const cocok = kamarId !== '' && option.dataset.kamar === kamarId;
        option.hidden = !cocok;
        option.disabled = !cocok;

        if (cocok && option.selected) {
            terpilih = true;
        }
    });

    if (!terpilih) {
        penghuni.value = '';
    }
}

document.addEventListener('change', (event) => {
    if (event.target.closest('[data-filter-kamar]')) {
        saringPenghuni();
    }
});

saringPenghuni();
