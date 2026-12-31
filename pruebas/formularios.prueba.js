import { expect, test } from './base.js';

// Una web ya en marcha puede tener el correo de verdad configurado: ahí no se envía nada
const soloEnLocal = () => test.skip(!!process.env.PRUEBAS_URL, 'Solo con la web que arrancan las propias pruebas');

test('se puede participar en el sorteo desde la portada', async ({ page }) => {
    soloEnLocal();
    await page.goto('/');
    const aviso = page.getByRole('link', { name: 'Participar en el sorteo' });
    test.skip(!(await aviso.count()), 'No hay ningún sorteo abierto');
    await aviso.click();

    await page.getByLabel('Nombre').fill('Ana');
    await page.getByLabel('Email').fill('ana@example.com');
    await page.getByRole('button', { name: 'Participar' }).click();
    await expect(page.locator('[name=bases]:invalid')).toBeFocused(); // sin aceptar las bases no se envía

    await page.getByRole('checkbox').check();
    await page.getByRole('button', { name: 'Participar' }).click();
    await expect(page.getByRole('status')).toContainText('Ya participas');
    await expect(page.getByRole('status')).toBeInViewport();
});

test('se puede pedir plaza en una clase', async ({ page }) => {
    soloEnLocal();
    await page.goto('/clases?clase=clases-semanales-de-pintura-y-dibujo');
    await expect(page.getByLabel('Clase')).toHaveValue('clases-semanales-de-pintura-y-dibujo');

    await page.getByLabel('Nombre').fill('Ana');
    await page.getByLabel('Email').fill('ana@example.com');
    await page.getByRole('checkbox').check();
    await page.getByRole('button', { name: 'Enviar inscripción' }).click();
    await expect(page.getByRole('status')).toContainText('He recibido tu solicitud');
    await expect(page.getByRole('status')).toBeInViewport();
});
