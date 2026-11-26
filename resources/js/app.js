document.querySelectorAll('form[data-solo-boton]').forEach((form) => {
    form.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' || event.target.closest('textarea')) {
            return;
        }

        event.preventDefault();
    });
});
