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
