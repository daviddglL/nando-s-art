// Carrusel de la portada: la pista se desliza sola con el dedo o la rueda (scroll-snap en CSS);
// los botones avanzan o retroceden una diapositiva y se desactivan al llegar a un extremo
export function iniciarCarruseles(raiz = document) {
    raiz.querySelectorAll('[data-carrusel]').forEach(iniciarCarrusel);
}

function iniciarCarrusel(carrusel) {
    const pista = carrusel.querySelector('[data-carrusel-pista]');
    const anterior = carrusel.querySelector('[data-carrusel-anterior]');
    const siguiente = carrusel.querySelector('[data-carrusel-siguiente]');
    if (!pista || !anterior || !siguiente) return;

    const reducirMovimiento = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

    // Lo que avanza un botón: el ancho de una diapositiva más el hueco entre ellas
    const paso = () => {
        const [primera, segunda] = pista.children;
        if (!primera) return pista.clientWidth;
        return segunda ? segunda.offsetLeft - primera.offsetLeft : primera.offsetWidth;
    };

    const mover = (sentido) =>
        pista.scrollBy({ left: sentido * paso(), behavior: reducirMovimiento ? 'auto' : 'smooth' });

    const actualizarBotones = () => {
        const max = pista.scrollWidth - pista.clientWidth;
        anterior.disabled = pista.scrollLeft <= 1;
        siguiente.disabled = pista.scrollLeft >= max - 1;
    };

    anterior.addEventListener('click', () => mover(-1));
    siguiente.addEventListener('click', () => mover(1));
    pista.addEventListener('scroll', actualizarBotones, { passive: true });
    window.addEventListener('resize', actualizarBotones);
    actualizarBotones();
}
