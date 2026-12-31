<?php

/*
|--------------------------------------------------------------------------
| Talleres: el carrusel de la portada
|--------------------------------------------------------------------------
|
| Los talleres y clases de Nando, sacados de su Instagram (@nandodelgadoart).
| Cada uno sale como una diapositiva del carrusel, en este orden.
| Para quitar uno, se borra su bloque; para añadir otro, se copia uno y se cambian los datos.
|
| - etiqueta: texto corto encima del título (fecha, «Cada semana»…) o null
| - imagen: fichero dentro de public/images/talleres/ (cuadrado, unos 640 px, mejor .webp)
| - alt: qué se ve en la foto, para quien no puede verla
| - enlace: la publicación de Instagram (o null para que no salga el enlace)
| - hasta: (opcional) último día del taller, como '2027-01-23': a partir del día siguiente deja de salir solo
| - inscripcion: (opcional) true para que se pueda elegir en el formulario de /clases
|
*/

return [
    [
        'etiqueta' => 'Sábado 23 de enero',
        'titulo' => 'Pintura sobre tela vaquera',
        'texto' => 'Traes tu chaqueta o tu prenda vaquera y te la llevas pintada por ti, con acrílico. No hace falta saber pintar: te ayudo con la idea, el dibujo y la técnica paso a paso. Turnos de 10:00 a 13:30 y de 16:30 a 20:00, 40 €, materiales incluidos, 6 plazas por turno, a partir de 13 años.',
        'imagen' => 'vaquera.webp',
        'alt' => 'Espalda de una chaqueta vaquera pintada a mano con remolinos amarillos y azules como en La noche estrellada',
        'enlace' => 'https://www.instagram.com/p/DhDNZieDmnp/',
        'hasta' => '2027-01-23',
        'inscripcion' => true,
    ],
    [
        'etiqueta' => 'Navidad',
        'titulo' => 'Postales navideñas en acuarela',
        'texto' => 'Un rato divertido y creativo pintando tus propias postales de Navidad. Sin experiencia previa y sin traer nada: todos los materiales están incluidos.',
        'imagen' => 'postales.webp',
        'alt' => 'Postales navideñas pintadas en acuarela: un cielo rosa y morado sobre una casita nevada, con adornos de Navidad alrededor',
        'enlace' => 'https://www.instagram.com/p/DgF-RtKEWaG/',
    ],
    [
        'etiqueta' => 'Cada semana',
        'titulo' => 'Clases semanales de pintura y dibujo',
        'texto' => 'Para aprender o mejorar en pintura y dibujo, sea cual sea tu nivel. Cuando el tiempo acompaña pintamos del natural al atardecer. También en inglés.',
        'imagen' => 'clases.webp',
        'alt' => 'Terraza del estudio al atardecer, con la puerta del estudio abierta y las luces encendidas',
        'enlace' => 'https://www.instagram.com/p/DgcGx-VES5D/',
        'inscripcion' => true,
    ],
    [
        'etiqueta' => 'Iniciación',
        'titulo' => 'Acuarela desde cero',
        'texto' => 'Ejercicios sencillos para tomar contacto con la acuarela: húmedo sobre húmedo, húmedo sobre seco, mezclas de color y composición.',
        'imagen' => 'bocetos.webp',
        'alt' => 'Pruebas de color en acuarela: manchas suaves de paisaje en tonos ocres, malvas, azules y grises',
        'enlace' => 'https://www.instagram.com/p/DfSqsHEkSAP/',
    ],
    [
        'etiqueta' => 'Inspiración',
        'titulo' => 'Pintar sobre objetos',
        'texto' => 'Si tiene una superficie, se puede pintar: una guitarra, una chaqueta vaquera… Un objeto cotidiano convertido en una pieza única.',
        'imagen' => 'guitarra.webp',
        'alt' => 'Detalle del cuerpo de una guitarra eléctrica pintada a mano en azules y ocres',
        'enlace' => 'https://www.instagram.com/p/DhQeWqKDwK4/',
    ],
];
