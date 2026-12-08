document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const button = form.querySelector('button[type="submit"][data-loading-text]');

    if (!button || button.disabled) {
        return;
    }

    button.disabled = true;
    button.textContent = button.dataset.loadingText;
});
