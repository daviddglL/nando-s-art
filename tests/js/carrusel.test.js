// @vitest-environment jsdom
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { iniciarCarruseles } from '../../resources/js/carrusel.js';

describe('carrusel de talleres', () => {
    let pista;
    let anterior;
    let siguiente;
    let puntos;

    const deslizarHasta = (left) => {
        pista.scrollLeft = left;
        pista.dispatchEvent(new Event('scroll'));
    };
    const inactivas = () => [...pista.children].map((d) => d.hasAttribute('data-inactiva'));

    beforeEach(() => {
        document.body.innerHTML = `
            <div data-carrusel>
                <ul data-carrusel-pista><li></li><li><a href="#x">Enlace</a></li><li></li></ul>
                <div data-carrusel-controles hidden>
                    <button data-carrusel-anterior></button>
                    <button data-carrusel-punto></button><button data-carrusel-punto></button><button data-carrusel-punto></button>
                    <button data-carrusel-siguiente></button>
                </div>
            </div>`;
        pista = document.querySelector('[data-carrusel-pista]');
        anterior = document.querySelector('[data-carrusel-anterior]');
        siguiente = document.querySelector('[data-carrusel-siguiente]');
        puntos = [...document.querySelectorAll('[data-carrusel-punto]')];

        // jsdom no calcula medidas: pista de 1000 px y diapositivas de 800 con 20 de hueco (se centran en 0, 820 y 1640)
        Object.defineProperty(pista, 'clientWidth', { value: 1000 });
        [...pista.children].forEach((d, i) => {
            Object.defineProperty(d, 'offsetLeft', { value: 100 + i * 820 });
            Object.defineProperty(d, 'offsetWidth', { value: 800 });
        });
        pista.scrollTo = vi.fn();

        iniciarCarruseles();
    });

    it('empieza centrado en la primera y enseña los controles', () => {
        expect(inactivas()).toEqual([false, true, true]);
        expect(anterior.disabled).toBe(true);
        expect(siguiente.disabled).toBe(false);
        expect(document.querySelector('[data-carrusel-controles]').hidden).toBe(false);
    });

    it('al deslizar, la activa es la más cercana al centro', () => {
        deslizarHasta(700);
        expect(inactivas()).toEqual([true, false, true]);
        expect(puntos.map((p) => p.getAttribute('aria-current'))).toEqual(['false', 'true', 'false']);

        deslizarHasta(1640);
        expect(inactivas()).toEqual([true, true, false]);
        expect(siguiente.disabled).toBe(true);
    });

    it('flechas, puntos y teclado centran la diapositiva que toca', () => {
        siguiente.click();
        expect(pista.scrollTo).toHaveBeenLastCalledWith(expect.objectContaining({ left: 820 }));

        puntos[2].click();
        expect(pista.scrollTo).toHaveBeenLastCalledWith(expect.objectContaining({ left: 1640 }));

        deslizarHasta(820);
        anterior.click();
        expect(pista.scrollTo).toHaveBeenLastCalledWith(expect.objectContaining({ left: 0 }));

        pista.dispatchEvent(new KeyboardEvent('keydown', { key: 'ArrowRight' }));
        expect(pista.scrollTo).toHaveBeenLastCalledWith(expect.objectContaining({ left: 1640 }));
    });

    it('pulsar una vecina la centra sin abrir su enlace; en la activa el enlace funciona', () => {
        const pulsarEnlace = () => {
            const clic = new MouseEvent('click', { bubbles: true, cancelable: true });
            pista.querySelector('a').dispatchEvent(clic);
            return clic.defaultPrevented;
        };

        expect(pulsarEnlace()).toBe(true);
        expect(pista.scrollTo).toHaveBeenLastCalledWith(expect.objectContaining({ left: 820 }));

        deslizarHasta(820);
        expect(pulsarEnlace()).toBe(false);
    });

    it('no falla en páginas sin carrusel', () => {
        document.body.innerHTML = '';
        expect(() => iniciarCarruseles()).not.toThrow();
    });
});
