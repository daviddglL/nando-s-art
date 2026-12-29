import { expect, test } from './base.js';

test('el email abre Gmail en ordenador y la app de correo en móvil', async ({ page, isMobile }) => {
    await page.goto('/contacto');
    const enlace = page.locator('main').getByRole('link', { name: 'info@fernandodelgadoart.com' });

    if (isMobile) {
        await expect(enlace).toHaveAttribute('href', 'mailto:info@fernandodelgadoart.com');
    } else {
        await expect(enlace).toHaveAttribute('href', /^https:\/\/mail\.google\.com\/.*to=info%40fernandodelgadoart\.com$/);
        await expect(enlace).toHaveAttribute('target', '_blank');
    }
});

test('el formulario no se envía si falta el mensaje', async ({ page }) => {
    let enviado = false;
    page.on('request', (peticion) => (enviado ||= peticion.method() === 'POST'));

    await page.goto('/contacto');
    await page.getByLabel('Nombre').fill('Ana');
    await page.locator('#contacto-email').fill('ana@example.com');
    await page.getByRole('button', { name: 'Enviar mensaje' }).click();

    await expect(page.locator('#contacto-mensaje:invalid')).toBeFocused();
    expect(enviado).toBe(false);
});

test('al enviar el formulario se ve el aviso de que ha llegado', async ({ page }) => {
    // Una web ya en marcha puede tener el correo de verdad configurado: ahí no se envía nada
    test.skip(!!process.env.PRUEBAS_URL, 'Solo con la web que arrancan las propias pruebas');

    await page.goto('/contacto');
    await page.getByLabel('Nombre').fill('Ana');
    await page.locator('#contacto-email').fill('ana@example.com');
    await page.locator('#contacto-mensaje').fill('Hola, me gustaría encargar un retrato de mi perro.');
    await page.getByRole('button', { name: 'Enviar mensaje' }).click();

    await expect(page.getByRole('status')).toContainText('Tu mensaje ha llegado');
});
