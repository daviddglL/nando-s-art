import { expect, test } from './base.js';

test('la foto de la obra se abre en grande y se cierra', async ({ page }) => {
    await page.goto('/obras/casa-en-la-isla');
    const visor = page.locator('#visor-obra');

    await page.locator('[data-lightbox-abrir]').first().click();
    await expect(visor).toBeVisible();
    await visor.getByRole('button', { name: 'Cerrar' }).click();
    await expect(visor).toBeHidden();
});

test('desde la ficha se llega al formulario con el nombre de la obra puesto', async ({ page }) => {
    await page.goto('/obras/casa-en-la-isla');
    await page.locator('a[href*="/contacto?obra="]').click();
    await expect(page.locator('#contacto-mensaje')).toHaveValue(/Casa en la Isla/);
});
