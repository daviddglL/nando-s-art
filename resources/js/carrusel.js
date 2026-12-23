// Carrusel de la portada: se centra en una diapositiva cada vez y atenúa las demás (data-inactiva).
// El deslizamiento con el dedo es del navegador (scroll-snap en CSS); aquí van las flechas, los puntos y el teclado
export function iniciarCarruseles(raiz = document) {
    raiz.querySelectorAll('[data-carrusel]').forEach(iniciarCarrusel);
}

function iniciarCarrusel(carrusel) {
    const pista = carrusel.querySelector('[data-carrusel-pista]');
    const controles = carrusel.querySelector('[data-carrusel-controles]');
    const anterior = carrusel.querySelector('[data-carrusel-anterior]');
    const siguiente = carrusel.querySelector('[data-carrusel-siguiente]');
    if (!pista?.children.length || !controles || !anterior || !siguiente) return;

    const diapositivas = [...pista.children];
    const puntos = [...carrusel.querySelectorAll('[data-carrusel-punto]')];
    let activa = 0;

    // Scroll que deja la diapositiva en el centro de la pista
    const posicion = (diapositiva) => diapositiva.offsetLeft + diapositiva.offsetWidth / 2 - pista.clientWidth / 2;

    const irA = (indice) => {
        const destino = diapositivas[indice];
        if (!destino) return;
        const reducirMovimiento = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
        pista.scrollTo({ left: posicion(destino), behavior: reducirMovimiento ? 'instant' : 'smooth' });
    };

    // La activa es la que está más cerca del centro
    const actualizar = () => {
        const distancias = diapositivas.map((d) => Math.abs(posicion(d) - pista.scrollLeft));
        activa = distancias.indexOf(Math.min(...distancias));

        diapositivas.forEach((d, i) => d.toggleAttribute('data-inactiva', i !== activa));
        puntos.forEach((p, i) => p.setAttribute('aria-current', String(i === activa)));
        anterior.disabled = activa === 0;
        siguiente.disabled = activa === diapositivas.length - 1;
    };

    anterior.addEventListener('click', () => irA(activa - 1));
    siguiente.addEventListener('click', () => irA(activa + 1));
    puntos.forEach((punto, i) => punto.addEventListener('click', () => irA(i)));

    // Pulsar una vecina la trae al centro, sin abrir todavía su enlace
    diapositivas.forEach((diapositiva, i) =>
        diapositiva.addEventListener('click', (evento) => {
            if (i === activa) return;
            evento.preventDefault();
            irA(i);
        }),
    );

    pista.addEventListener('keydown', (evento) => {
        const sentido = { ArrowLeft: -1, ArrowRight: 1 }[evento.key];
        if (!sentido) return;
        evento.preventDefault();
        irA(activa + sentido);
    });

    pista.addEventListener('scroll', actualizar, { passive: true });
    window.addEventListener('resize', actualizar);
    controles.hidden = false;
    actualizar();
}
