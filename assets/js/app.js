const navButtons = document.querySelectorAll('[data-target]');
const sections = document.querySelectorAll('.content-section');

navButtons.forEach((button) => {
    button.addEventListener('click', () => {
        const targetId = button.getAttribute('data-target');

        sections.forEach((section) => {
            section.classList.toggle('active', section.id === targetId);
        });

        navButtons.forEach((nav) => nav.classList.toggle('active', nav === button));

        const targetSection = document.getElementById(targetId);
        if (targetSection) {
            targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

const sliderTrack = document.querySelector('.slider-track');
const slides = document.querySelectorAll('.slide');
let currentSlide = 0;

function goToSlide(index) {
    if (!sliderTrack) return;
    currentSlide = (index + slides.length) % slides.length;
    sliderTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
}

if (slides.length > 0) {
    setInterval(() => {
        goToSlide(currentSlide + 1);
    }, 6000);
}

const contactForm = document.getElementById('contactForm');
const feedback = document.querySelector('.feedback');

if (contactForm) {
    contactForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const submitButton = contactForm.querySelector('button[type="submit"]');
        const formData = new FormData(contactForm);

        submitButton.disabled = true;
        feedback.textContent = 'Transmission en cours...';

        try {
            const response = await fetch('contact_submit.php', {
                method: 'POST',
                body: formData,
            });

            const data = await response.json();
            feedback.textContent = data.message || 'Opération terminée.';
            feedback.style.color = data.success ? '#22d3ee' : '#f87171';

            if (data.success) {
                contactForm.reset();
            }
        } catch (error) {
            feedback.textContent = 'Impossible de contacter le serveur.';
            feedback.style.color = '#f87171';
        } finally {
            submitButton.disabled = false;
        }
    });
}
