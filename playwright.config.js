import { defineConfig, devices } from '@playwright/test';

// Pruebas en navegador (carpeta pruebas/): recorren la web como un visitante, en ordenador y en móvil.
// `npm run pruebas` arranca la web en un puerto propio. Con PRUEBAS_URL se prueba una que ya esté en marcha.
const PUERTO = 8123;
const urlExterna = process.env.PRUEBAS_URL;

export default defineConfig({
    testDir: 'pruebas',
    testMatch: '**/*.prueba.js',
    outputDir: 'pruebas/resultados',
    reporter: [['list'], ['html', { outputFolder: 'pruebas/informe', open: 'never' }]],
    fullyParallel: true,
    forbidOnly: !!process.env.CI,
    use: {
        baseURL: urlExterna ?? `http://127.0.0.1:${PUERTO}`,
        locale: 'es-ES',
        screenshot: 'only-on-failure',
        trace: 'retain-on-failure',
    },
    projects: [
        { name: 'ordenador', use: { ...devices['Desktop Chrome'] } },
        { name: 'movil', use: { ...devices['Pixel 7'] } },
    ],
    webServer: urlExterna
        ? undefined
        : {
              // --no-reload: sin él, artisan no pasa estas variables a la web
              command: `php artisan serve --no-reload --host=127.0.0.1 --port=${PUERTO}`,
              url: `http://127.0.0.1:${PUERTO}`,
              reuseExistingServer: false,
              // Los correos no salen de aquí y el límite de mensajes por minuto no corta las pruebas
              env: { MAIL_MAILER: 'array', CACHE_STORE: 'array' },
          },
});
