document.addEventListener("DOMContentLoaded", () => {

    var persoSlides = new Swiper('.swiper-container', {
        loop: true,
        effect: 'coverflow',
        speed: 1000,
        autoplay: {
            delay: 2000
        },
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: 'auto',
        coverflowEffect: {
            rotate: 45, 
            depth: 120, 
            stretch: 7,
            modifier: 1.5,
            slideShadows: true, 
        }

    });
});