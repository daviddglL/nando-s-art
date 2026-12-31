<?php

use App\Galeria\Catalogo;
use App\Galeria\Sorteo;
use App\Galeria\Taller;
use App\Notifications\ParticipacionSorteo;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;

// Los formularios de /sorteo y /clases mandan un email al artista y no guardan nada

beforeEach(function () {
    config(['contacto.email' => 'artista@example.com']);
    $this->travelTo('2027-01-10 12:00'); // sorteo de enero abierto y taller de tela vaquera sin pasar
});

function participacion(array $cambios = []): array
{
    return array_merge(['nombre' => 'Ana', 'email' => 'ana@example.com', 'mes' => '2027-01', 'bases' => '1'], $cambios);
}

function inscripcion(array $cambios = []): array
{
    return array_merge([
        'clase' => 'pintura-sobre-tela-vaquera', 'nombre' => 'Ana', 'email' => 'ana@example.com',
        'telefono' => '+34 600 00 00 00', 'mensaje' => 'Prefiero el turno de tarde', 'privacidad' => '1',
    ], $cambios);
}

test('la participación en el sorteo llega por email con el mes en el asunto', function () {
    Notification::fake();

    $this->post('/sorteo', participacion())->assertRedirect(route('sorteo'))->assertSessionHas('success');

    Notification::assertSentOnDemand(ParticipacionSorteo::class, function ($aviso, $canales, AnonymousNotifiable $destino) {
        $correo = $aviso->toMail($destino);

        return $destino->routes['mail'] === 'artista@example.com'
            && $correo->subject === 'Sorteo enero 2027: Ana'
            && $correo->replyTo === [['ana@example.com', 'Ana']];
    });
});

test('la inscripción llega por email con la clase, el teléfono y el mensaje', function () {
    config(['mail.default' => 'array']);

    $this->post('/clases', inscripcion(['mensaje' => 'Turno de tarde [pulsa](https://malo.example)']))
        ->assertRedirect(route('clases'))->assertSessionHas('success');

    $correo = app('mailer')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
    expect($correo->getSubject())->toBe('Inscripción a «Pintura sobre tela vaquera»: Ana')
        ->and($correo->getHtmlBody())->toContain('600 00 00 00')->toContain('Turno de tarde')->not->toContain('href="https://malo.example"');
});

test('los formularios validan sus campos', function (string $url, array $datos, string $campo) {
    Notification::fake();

    $this->post($url, $datos)->assertSessionHasErrors($campo)->assertRedirect(url($url).'#formulario');

    Notification::assertNothingSent();
})->with([
    'sorteo sin nombre' => fn () => ['/sorteo', participacion(['nombre' => '']), 'nombre'],
    'sorteo con email malo' => fn () => ['/sorteo', participacion(['email' => 'no']), 'email'],
    'sorteo sin aceptar las bases' => fn () => ['/sorteo', participacion(['bases' => null]), 'bases'],
    'sorteo de otro mes' => fn () => ['/sorteo', participacion(['mes' => '2026-12']), 'mes'],
    'sorteo con la trampa rellena' => fn () => ['/sorteo', participacion(['web' => 'spam']), 'web'],
    'clase que no existe' => fn () => ['/clases', inscripcion(['clase' => 'escultura']), 'clase'],
    'clase sin inscripción' => fn () => ['/clases', inscripcion(['clase' => 'pintar-sobre-objetos']), 'clase'],
    'clase enviada como lista' => fn () => ['/clases', inscripcion(['clase' => ['x']]), 'clase'],
    'teléfono que no lo es' => fn () => ['/clases', inscripcion(['telefono' => 'llámame']), 'telefono'],
    'clases sin permiso' => fn () => ['/clases', inscripcion(['privacidad' => null]), 'privacidad'],
    'clases con la trampa rellena' => fn () => ['/clases', inscripcion(['web' => 'spam']), 'web'],
]);

test('si el correo falla se avisa y no se pierde lo escrito', function (string $url, array $datos) {
    config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);

    $this->post($url, $datos)->assertSessionHas('error')->assertSessionHasInput('nombre');
})->with([
    'sorteo' => fn () => ['/sorteo', participacion()],
    'clases' => fn () => ['/clases', inscripcion()],
]);

test('como mucho 3 envíos por minuto, sin gastar los de otro formulario', function () {
    Notification::fake();

    foreach (range(1, 3) as $i) {
        $this->post('/sorteo', participacion())->assertRedirect();
    }
    $this->post('/sorteo', participacion())->assertTooManyRequests();
    $this->post('/clases', inscripcion())->assertSessionHas('success');
});

test('el sorteo se cierra solo al acabar el mes, en hora de España', function () {
    $this->travelTo('2027-01-31 22:30 UTC'); // 23:30 en Madrid
    $this->get('/sorteo')->assertOk()->assertSee('Sorteo de enero 2027')->assertSee('id="formulario"', false);

    $this->travelTo('2027-01-31 23:30 UTC'); // ya es 1 de febrero en Madrid
    $fichero = tempnam(sys_get_temp_dir(), 'sorteo');
    file_put_contents($fichero, "<?php return ['sorteos' => [['mes' => '2027-03', 'obra' => 'caseta-rustica'], ['mes' => '2027-01', 'obra' => 'casa-embrujada'], ['mes' => '2027-02', 'obra' => 'casa-en-la-isla']]];");

    try {
        expect(Sorteo::actual(app(Catalogo::class), $fichero)?->nombre())->toBe('febrero 2027');
    } finally {
        unlink($fichero);
    }
});

test('sin sorteo abierto no hay formulario ni aviso en la portada', function () {
    $this->travelTo('2099-01-01');

    $this->get('/sorteo')->assertOk()->assertSee('no hay ningún sorteo abierto')->assertDontSee('id="formulario"', false);
    $this->get('/')->assertOk()->assertDontSee('Participar en el sorteo');
    $this->post('/sorteo', participacion())->assertSessionHasErrors('mes');
});

test('un sorteo mal escrito da un error claro', function (array $datos, string $error) {
    expect(fn () => Sorteo::desdeArray($datos, app(Catalogo::class)))->toThrow(InvalidArgumentException::class, $error);
})->with([
    'mes' => [['mes' => 'enero', 'obra' => 'casa-embrujada'], "tiene que ser como '2027-01'"],
    'obra' => [['mes' => '2027-01', 'obra' => 'no-existe'], 'La obra «no-existe» del sorteo de 2027-01'],
]);

test('desde el carrusel se llega con la clase elegida', function () {
    $this->get('/')->assertSee(route('clases', ['clase' => 'pintura-sobre-tela-vaquera']), false);

    $this->get('/clases?clase=pintura-sobre-tela-vaquera')->assertSee('value="pintura-sobre-tela-vaquera" selected', false);
    $this->get('/clases?clase[]=x')->assertOk()->assertDontSee(' selected', false);
});

test('un taller que ya ha pasado no admite inscripciones', function () {
    $this->travelTo('2027-01-24 09:00');

    expect(Taller::conInscripcion()->keys()->all())->toBe(['clases-semanales-de-pintura-y-dibujo']);
    $this->post('/clases', inscripcion())->assertSessionHasErrors('clase');
});
