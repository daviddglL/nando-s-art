import { expect, test } from './base.js';

test('los talleres pasan de uno en uno con las flechas', async ({ page }) => {
    await page.goto('/');
    const carrusel = page.locator('[data-carrusel]');
    const diapositivas = carrusel.locator('[data-carrusel-pista] > li');
    const activa = carrusel.locator('[data-carrusel-pista] > li:not([data-inactiva])');
    const siguiente = carrusel.getByRole('button', { name: 'Taller siguiente' });
    const total = await diapositivas.count();
    await carrusel.scrollIntoViewIfNeeded();

    await expect(carrusel.getByRole('button', { name: 'Taller anterior' })).toBeDisabled();
    for (let numero = 1; numero <= total; numero++) {
        await expect(activa).toHaveCount(1);
        await expect(activa).toHaveAttribute('aria-label', new RegExp(`^${numero} de ${total}:`));
        await expect(activa).toBeInViewport({ ratio: 0.5 });
        if (numero < total) await siguiente.click();
    }
    await expect(siguiente).toBeDisabled();
});

test('las obras destacadas llevan a su ficha', async ({ page }) => {
    await page.goto('/');
    const obra = page.locator('section[aria-labelledby="titulo-destacadas"] a[href*="/obras/"]').first();
    const destino = await obra.getAttribute('href');
    await obra.click();
    await expect(page).toHaveURL(destino);
});

test('la frase del día sale si el servicio responde y se esconde si falla', async ({ page }) => {
    const frase = page.locator('#frase-del-dia');

    await page.goto('/');
    await expect(frase).toBeHidden();

    await page.route('**/frase-proxy', (ruta) => ruta.fulfill({ json: { phrase: 'Pintar es otra forma de mirar', author: 'Prueba' } }));
    await page.reload();
    await expect(frase).toContainText('Pintar es otra forma de mirar');
});
