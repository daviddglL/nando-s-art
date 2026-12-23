// En ordenador, los enlaces de email abren Gmail en otra pestaña con el destinatario ya puesto.
// En móvil (y sin JS) se queda el mailto:, que abre la aplicación de correo: ahí Gmail ya es una app.
export function iniciarGmail(raiz = document) {
    if (!window.matchMedia?.('(hover: hover) and (pointer: fine)').matches) return;

    raiz.querySelectorAll('a[href^="mailto:"]').forEach((enlace) => {
        const parametros = new URLSearchParams({ view: 'cm', fs: '1', to: enlace.getAttribute('href').slice('mailto:'.length) });
        enlace.href = `https://mail.google.com/mail/?${parametros}`;
        enlace.target = '_blank';
        enlace.rel = 'noopener noreferrer';
        enlace.title = 'Escribir desde Gmail';
    });
}
