import { expect, test } from './base.js';

const PAGINAS = ['/', '/galeria', '/obras/casa-en-la-isla', '/clases', '/sorteo', '/sobre-mi', '/contacto'];

for (const ruta of PAGINAS) {
    test(`${ruta} carga entera, sin errores y sin salirse por los lados`, async ({ page }) => {
        const errores = [];
        page.on('pageerror', (error) => errores.push(error.message));
        page.on('response', (respuesta) => {
            if (respuesta.status() >= 400 && !respuesta.url().endsWith('/frase-proxy')) {
                errores.push(`${respuesta.status()} ${respuesta.url()}`);
            }
        });

        await page.goto(ruta);
        await expect(page.locator('h1')).toBeVisible();

        // Las fotos llevan loading="lazy": se piden todas para comprobar que ninguna está rota
        await page.evaluate(() => document.querySelectorAll('img').forEach((img) => (img.loading = 'eager')));
        await expect
            .poll(() => page.evaluate(() => [...document.images].filter((img) => !img.naturalWidth).map((img) => img.src)))
            .toEqual([]);

        expect(await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth)).toBeLessThanOrEqual(0);
        expect(errores).toEqual([]);
    });
}

test('una dirección que no existe enseña la página de error', async ({ page }) => {
    const respuesta = await page.goto('/no-existe');
    expect(respuesta.status()).toBe(404);
    await expect(page.locator('h1')).toBeVisible();
});

test('el menú lleva a cada página', async ({ page, isMobile }) => {
    await page.goto('/');
    for (const [nombre, ruta] of [['Galería', '/galeria'], ['Clases', '/clases'], ['Sorteo', '/sorteo'], ['Sobre mí', '/sobre-mi'], ['Contacto', '/contacto'], ['Inicio', '/']]) {
        if (isMobile) await page.getByRole('button', { name: 'Abrir menú' }).click();
        await page.locator('#menu-principal').getByRole('link', { name: nombre, exact: true }).click();
        await expect(page).toHaveURL((url) => url.pathname === ruta);
    }
});
