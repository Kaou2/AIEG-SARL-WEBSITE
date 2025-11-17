const scrollButtons = document.querySelectorAll('[data-scroll]');
const form = document.getElementById('brief-form');
const successMessage = document.querySelector('.form__success');
const yearSpan = document.getElementById('year');

scrollButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        const target = document.querySelector(btn.dataset.scroll);
        target?.scrollIntoView({ behavior: 'smooth' });
    });
});

yearSpan.textContent = new Date().getFullYear();

const validators = {
    name: value => value.trim().length >= 3 || 'Merci d’indiquer un nom valide.',
    email: value => /\S+@\S+\.\S+/.test(value) || 'Adresse email invalide.',
    sector: value => value !== '' || 'Sélectionnez un secteur.',
    message: value => value.trim().length >= 10 || 'Ajoutez quelques précisions.'
};

form?.addEventListener('submit', event => {
    event.preventDefault();
    let isValid = true;

    Object.entries(validators).forEach(([field, validator]) => {
        const input = form.elements[field];
        const errorEl = form.querySelector(`[data-for="${field}"]`);
        const result = validator(input.value);

        if (result !== true) {
            errorEl.textContent = result;
            isValid = false;
        } else {
            errorEl.textContent = '';
        }
    });

    if (isValid) {
        successMessage.textContent = 'Merci ! Notre équipe vous contacte sous 24h.';
        form.reset();
        setTimeout(() => (successMessage.textContent = ''), 5000);
    }
});
