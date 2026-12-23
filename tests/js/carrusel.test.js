// @vitest-environment jsdom
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { iniciarCarruseles } from '../../resources/js/carrusel.js';

describe('carrusel de talleres', () => {
    let pista;
    let anterior;
    let siguiente;

    beforeEach(() => {
        document.body.innerHTML = `
            <div data-carrusel>
                <button data-carrusel-anterior></button>
                <button data-carrusel-siguiente></button>
                <ul data-carrusel-pista><li></li><li></li><li></li></ul>
            </div>`;
        pista = document.querySelector('[data-carrusel-pista]');
        anterior = document.querySelector('[data-carrusel-anterior]');
        siguiente = document.querySelector('[data-carrusel-siguiente]');

        // jsdom no calcula medidas: se simulan tres diapositivas de 300 px con 20 px de hueco en una pista de 640
        const [primera, segunda] = pista.children;
        Object.defineProperty(primera, 'offsetLeft', { value: 0 });
        Object.defineProperty(segunda, 'offsetLeft', { value: 320 });
        Object.defineProperty(pista, 'scrollWidth', { value: 960 });
        Object.defineProperty(pista, 'clientWidth', { value: 640 });
        pista.scrollBy = vi.fn();

        iniciarCarruseles();
    });

    it('al empezar no se puede ir hacia atrás, pero sí hacia delante', () => {
        expect(anterior.disabled).toBe(true);
        expect(siguiente.disabled).toBe(false);
    });

    it('los botones mueven la pista una diapositiva', () => {
        siguiente.click();
        expect(pista.scrollBy).toHaveBeenLastCalledWith(expect.objectContaining({ left: 320 }));

        // «anterior» solo funciona cuando ya se ha avanzado (un botón desactivado no recibe clics)
        pista.scrollLeft = 320;
        pista.dispatchEvent(new Event('scroll'));
        anterior.click();
        expect(pista.scrollBy).toHaveBeenLastCalledWith(expect.objectContaining({ left: -320 }));
    });

    it('al llegar al final se desactiva «siguiente»', () => {
        pista.scrollLeft = 320;
        pista.dispatchEvent(new Event('scroll'));

        expect(anterior.disabled).toBe(false);
        expect(siguiente.disabled).toBe(true);
    });

    it('no falla en páginas sin carrusel', () => {
        document.body.innerHTML = '';
        expect(() => iniciarCarruseles()).not.toThrow();
    });
});
