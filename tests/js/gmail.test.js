// @vitest-environment jsdom
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { iniciarGmail } from '../../resources/js/gmail.js';

const conRaton = (matches) => vi.stubGlobal('matchMedia', () => ({ matches }));

describe('enlaces de email', () => {
    beforeEach(() => {
        document.body.innerHTML = '<a id="email" href="mailto:hola@example.com">hola@example.com</a><a id="otro" href="/galeria">Galería</a>';
    });
    afterEach(() => vi.unstubAllGlobals());

    it('en ordenador abren Gmail con el destinatario puesto', () => {
        conRaton(true);
        iniciarGmail();

        const enlace = document.getElementById('email');
        const url = new URL(enlace.href);
        expect(url.origin + url.pathname).toBe('https://mail.google.com/mail/');
        expect(url.searchParams.get('view')).toBe('cm');
        expect(url.searchParams.get('to')).toBe('hola@example.com');
        expect(enlace.target).toBe('_blank');
        expect(document.getElementById('otro').getAttribute('href')).toBe('/galeria');
    });

    it('en móvil se queda el mailto: para abrir la app de correo', () => {
        conRaton(false);
        iniciarGmail();
        expect(document.getElementById('email').getAttribute('href')).toBe('mailto:hola@example.com');
    });
});
