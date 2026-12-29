// @vitest-environment jsdom
import { afterEach, beforeAll, beforeEach, describe, expect, it, vi } from 'vitest';

describe('frase del día', () => {
    const seccion = () => document.querySelector('[data-frase]');
    const cargarPagina = () => document.dispatchEvent(new Event('DOMContentLoaded'));

    beforeAll(() => import('../../resources/js/frase.js'));

    beforeEach(() => {
        document.body.innerHTML = '<section data-frase hidden><div id="frase-del-dia"></div></section>';
        vi.spyOn(console, 'error').mockImplementation(() => {});
    });

    afterEach(() => {
        vi.unstubAllGlobals();
        vi.restoreAllMocks();
    });

    it('enseña la frase y su autor, sin interpretar HTML', async () => {
        vi.stubGlobal('fetch', vi.fn().mockResolvedValue({ ok: true, json: async () => ({ phrase: '<b>Hola</b>', author: 'Goya' }) }));
        cargarPagina();

        await vi.waitFor(() => expect(seccion().hidden).toBe(false));
        expect(seccion().textContent).toContain('«<b>Hola</b>»');
        expect(seccion().textContent).toContain('Goya');
        expect(seccion().querySelector('b')).toBeNull();
    });

    it('si el servicio falla, la sección sigue escondida', async () => {
        vi.stubGlobal('fetch', vi.fn().mockResolvedValue({ ok: false, status: 503 }));
        cargarPagina();

        await vi.waitFor(() => expect(console.error).toHaveBeenCalled());
        expect(seccion().hidden).toBe(true);
    });

    it('en las demás páginas no pide nada', () => {
        document.body.innerHTML = '';
        const fetch = vi.fn();
        vi.stubGlobal('fetch', fetch);
        cargarPagina();
        expect(fetch).not.toHaveBeenCalled();
    });
});
