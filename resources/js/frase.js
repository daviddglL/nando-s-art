document.addEventListener('DOMContentLoaded', function () {
    const fraseContainer = document.getElementById('frase-del-dia');
    // Solo la landing tiene el hueco para la frase
    if (!fraseContainer) return;

    fetch('/frase-proxy')
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.json();
        })
        .then(data => {
            // textContent en vez de innerHTML: el texto viene de un servicio externo
            const cita = document.createElement('blockquote');
            cita.className = 'font-display font-bold text-2xl md:text-4xl leading-tight text-tinta';
            cita.textContent = `«${data.phrase}»`;

            const autor = document.createElement('p');
            autor.className = 'mt-4 text-tinta-suave';
            autor.textContent = `— ${data.author ?? 'Anónimo'}`;

            fraseContainer.replaceChildren(cita, autor);
            fraseContainer.closest('[data-frase]').hidden = false;
        })
        // Si el servicio externo falla, el hueco se queda oculto
        .catch(error => {
            console.error('Error al obtener la frase:', error);
        });
});
