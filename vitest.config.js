import { defineConfig } from 'vitest/config';

// Tests de JS (galería, carrusel, menú, visor, Gmail y frase del día). Se ejecutan con `npm test`.
export default defineConfig({
    test: {
        include: ['tests/js/**/*.test.js'],
    },
});
