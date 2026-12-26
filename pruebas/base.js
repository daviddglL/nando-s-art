import { test as base, expect } from '@playwright/test';

// La frase del día viene de un servicio externo: aquí falla siempre, para que las pruebas no dependan de él.
// La prueba que la necesita pone su propia respuesta.
export const test = base.extend({
    page: async ({ page }, use) => {
        await page.route('**/frase-proxy', (ruta) => ruta.fulfill({ status: 503, json: {} }));
        await use(page);
    },
});

export { expect };
