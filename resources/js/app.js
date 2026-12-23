document.addEventListener('DOMContentLoaded', () => {
    const burger = document.getElementById('burger');
    const nav = document.getElementById('nav');

    if (burger && nav) {
        burger.addEventListener('click', () => {
            const open = nav.classList.toggle('is-open');

            burger.setAttribute('aria-expanded', String(open));
            burger.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
        });

        nav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                nav.classList.remove('is-open');
                burger.setAttribute('aria-expanded', 'false');
                burger.setAttribute('aria-label', 'Abrir menú');
            });
        });
    }

    const eventsTrack = document.getElementById('eventosTrack');
    const previousButton = document.getElementById('evPrev');
    const nextButton = document.getElementById('evNext');

    if (eventsTrack && previousButton && nextButton) {
        const eventStep = () => {
            const firstEvent = eventsTrack.querySelector('.evento');

            return firstEvent ? firstEvent.getBoundingClientRect().width + 16 : 320;
        };

        previousButton.addEventListener('click', () => {
            eventsTrack.scrollBy({ left: -eventStep(), behavior: 'smooth' });
        });

        nextButton.addEventListener('click', () => {
            eventsTrack.scrollBy({ left: eventStep(), behavior: 'smooth' });
        });
    }
});
