let currentSlide = 0;

function openModal(index) {
    document.getElementById('myModal').style.display = 'block';
    currentSlide = index;
    showSlide(currentSlide);
}

function closeModal() {
    document.getElementById('myModal').style.display = 'none';
}

function moveSlide(n) {
    const slides = document.querySelectorAll('.carousel-item');
    const totalSlides = slides.length;
    
    currentSlide = (currentSlide + n + totalSlides) % totalSlides; // Ensure index is within range
    showSlide(currentSlide);
}

function showSlide(index) {
    const slides = document.querySelector('.carousel-inner');
    const slideWidth = slides.querySelector('.carousel-item').clientWidth;
    slides.style.transform = `translateX(-${index * slideWidth}px)`;
}

// Close modal when clicking outside of the modal-content
window.onclick = function(event) {
    if (event.target == document.getElementById('myModal')) {
        closeModal();
    }
}
