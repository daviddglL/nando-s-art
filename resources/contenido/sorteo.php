<?php

/*
|--------------------------------------------------------------------------
| Sorteo mensual de obras (/sorteo)
|--------------------------------------------------------------------------
|
| sorteos: uno por mes, con el mes ('2027-01') y el slug de la obra que se sortea (el de obras.php).
| La web enseña sola el primero que no haya terminado: se puede participar hasta el último día de su mes
| y al día siguiente pasa al próximo. Si no queda ninguno, dice que no hay sorteo y quita el formulario.
|
| Cada participación llega por email con el asunto «Sorteo enero 2027: nombre». La web no guarda nada:
| la lista de participantes son esos correos, y el ganador se elige a mano entre ellos.
|
| bases: las condiciones, una por línea. BORRADOR: Nando tiene que confirmarlas antes de publicar.
|
*/

return [
    'sorteos' => [
        ['mes' => '2027-01', 'obra' => 'casa-embrujada'],
    ],

    'bases' => [
        'Participar es gratis.',
        'Una participación por persona cada mes.',
        'Se puede participar hasta el último día del mes.',
        'Al terminar el plazo se elige al azar a una persona entre las que han participado.',
        'Se avisa a quien gane por email para acordar la entrega.',
        'Tu nombre y tu email se usan solo para este sorteo.',
    ],
];
