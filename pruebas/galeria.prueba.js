import { expect, test } from './base.js';

const central = (page) => page.locator('[data-posicion="0"]');

test('las flechas pasan de obra y el enlace abre su ficha', async ({ page }) => {
    await page.goto('/galeria');
    const titulo = central(page).locator('h3');
    const primera = await titulo.textContent();

    await page.getByRole('button', { name: 'Obra siguiente' }).click();
    await expect(titulo).not.toHaveText(primera);
    await page.getByRole('button', { name: 'Obra anterior' }).click();
    await expect(titulo).toHaveText(primera);

    await central(page).getByRole('link', { name: `Ver la ficha de ${primera}` }).click();
    await expect(page.locator('h1')).toHaveText(primera);
});

test('se puede filtrar por técnica y buscar por nombre, sin tildes', async ({ page }) => {
    await page.goto('/galeria');
    const acuarela = page.getByRole('button', { name: 'Acuarela', exact: true });
    await acuarela.click();
    await expect(acuarela).toHaveAttribute('aria-pressed', 'true');
    await expect(page).toHaveURL(/estilo=acuarela/);

    await page.getByLabel('Buscar').fill('rustica');
    await expect(page.locator('article')).toHaveCount(1);
    await expect(central(page).locator('h3')).toHaveText('Caseta Rústica');

    await page.getByLabel('Buscar').fill('esto no existe');
    await expect(page.locator('article')).toHaveCount(0);
});
