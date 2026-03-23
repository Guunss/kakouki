document.addEventListener("DOMContentLoaded", () => {
    const observer = new IntersectionObserver(elements => {
        elements.forEach(element => {
            if (element.isIntersecting) {
                element.target.classList.add('visible');
                return;
            }
            element.target.classList.remove('visible');
        });
    });

    const titresAnimes = document.querySelectorAll('.anime');

    titresAnimes.forEach((titre) => { observer.observe(titre) });
    observer.observe(document.querySelector('#place'));

    var s = skrollr.init({
        forceHeight : false
    });
});

document.addEventListener('scroll', () => {
    const sectionPlace = document.querySelector('#place');
    if (sectionPlace.classList.contains('visible')) {
        const sectionRect = sectionPlace.getBoundingClientRect();
        const offset = Math.min(Math.max(0, sectionRect.top), 300);
        const translateValue = 300 - offset;
        document.querySelector('#nuage_lieu').style.transform = `translateX(-${translateValue}px)`; 
    }
});



document.querySelector('#burger-menu').addEventListener('click', () => {
    document.querySelector('#menu').classList.toggle('menu-open');
    document.querySelector('#burger-menu').classList.toggle('menu-open');
})

document.querySelector('#menu').addEventListener('click', () => {
    document.querySelector('#menu').classList.toggle('menu-open');
    document.querySelector('#burger-menu').classList.toggle('menu-open');
})

