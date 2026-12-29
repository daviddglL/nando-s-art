<?php

/*
|--------------------------------------------------------------------------
| Páginas de texto: «Sobre mí», «Contacto» y las que se quieran añadir
|--------------------------------------------------------------------------
|
| Se cambian aquí, sin panel. Los saltos de línea dobles (\n\n) separan párrafos.
|
| Cada bloque es una página: su nombre ('sobre-mi') es la dirección (/sobre-mi) y sale sola en el menú,
| el pie y el sitemap, en este orden. Para añadir una, copia el bloque de «Sobre mí», cámbiale el nombre
| (minúsculas y guiones) y los textos. Usa la vista genérica (resources/views/paginas/texto.blade.php)
| salvo que se cree una propia con su nombre. En el servidor, después: `php artisan optimize`.
| «sobre-mi» y «contacto» no se pueden quitar: la portada, el pie y el formulario los usan.
| El primer párrafo de «Sobre mí» sale también en la portada.
|
| La foto de «Sobre mí» va en public/images/. Si se deja en null sale la de siempre (nandofoto-352.webp).
| En «Contacto», los campos que se dejen en null no salen en la web.
|
| Los mensajes del formulario de contacto llegan a CONTACTO_EMAIL (en el .env del servidor)
| o, si no está puesto, al email de aquí abajo.
|
*/

return [
    'sobre-mi' => [
        'titulo' => 'Sobre mí',
        'contenido' => "Soy Fernando Delgado, un apasionado del arte y el diseño con años de experiencia en distintas técnicas y estilos.\n\nDesde acuarelas suaves hasta trazos marcados con rotulador, cada obra cuenta una historia distinta. En este sitio comparto mi trabajo, mi evolución y mis ideas.",
        'foto' => null,
    ],

    'contacto' => [
        'titulo' => 'Contacto',
        'contenido' => "¿Quieres una obra, un encargo personalizado o simplemente saludar? Escríbeme y te respondo lo antes posible.\n\nSi ya tienes una idea concreta, cuéntame en el mensaje las medidas, la técnica y lo que te imaginas.",
        'email' => 'info@fernandodelgadoart.com',
        'telefono' => null,
        'instagram' => 'https://www.instagram.com/nandomtgalters/',
        'ubicacion' => null,
    ],
];
