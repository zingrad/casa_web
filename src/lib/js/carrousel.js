   document.addEventListener("DOMContentLoaded", () => {
    const slidesContainer = document.querySelector(".slides");
    const slides = document.querySelectorAll(".slide");
    const prevBtn = document.querySelector(".prev");
    const nextBtn = document.querySelector(".next");

    let currentIndex = 0;
    const totalSlides = slides.length;

    function updateSlide() {
      slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
    }

    function nextSlide() {
      currentIndex = (currentIndex + 1) % totalSlides;
      updateSlide();
    }

    function prevSlide() {
      currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
      updateSlide();
    }

    nextBtn.addEventListener("click", nextSlide);
    prevBtn.addEventListener("click", prevSlide);

    // 🔁 Auto-play (opcional)
    let autoPlay = setInterval(nextSlide, 5000);

    // Pausa autoplay ao passar o mouse
    slidesContainer.addEventListener("mouseenter", () => {
      clearInterval(autoPlay);
    });

    slidesContainer.addEventListener("mouseleave", () => {
      autoPlay = setInterval(nextSlide, 5000);
    });
  });
