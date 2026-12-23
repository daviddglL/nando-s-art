import './frase';
import { iniciarCarruseles } from './carrusel.js';
import { iniciarLightbox } from './lightbox.js';
import { iniciarMenu } from './menu.js';

document.addEventListener('DOMContentLoaded', () => {
    iniciarMenu();
    iniciarCarruseles();
    iniciarLightbox();
});
