const slides = document.querySelectorAll('.slide');
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');
const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');
const yearSpan = document.getElementById('year');

let currentSlide = 0;
let autoPlay;

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
    currentSlide = index;
}

function nextSlide() {
    const next = (currentSlide + 1) % slides.length;
    showSlide(next);
}

function prevSlide() {
    const prev = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(prev);
}

function startAutoPlay() {
    autoPlay = setInterval(nextSlide, 6000);
}

function resetAutoPlay() {
    clearInterval(autoPlay);
    startAutoPlay();
}

nextBtn?.addEventListener('click', () => {
    nextSlide();
    resetAutoPlay();
});

prevBtn?.addEventListener('click', () => {
    prevSlide();
    resetAutoPlay();
});

navToggle?.addEventListener('click', () => {
    navLinks.classList.toggle('open');
});

document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => navLinks.classList.remove('open'));
});

if (yearSpan) {
    yearSpan.textContent = new Date().getFullYear();
}

showSlide(currentSlide);
startAutoPlay();
