<?php

use App\Galeria\Catalogo;
use App\Galeria\Pagina;
use App\Galeria\Taller;

// Las páginas públicas salen con las obras de resources/contenido/obras.php

test('la portada enseña las obras destacadas y el comienzo de «Sobre mí»', function () {
    $destacadas = app(Catalogo::class)->destacadas();

    expect($destacadas)->not->toBeEmpty();

    $respuesta = $this->get('/')->assertOk();
    foreach ($destacadas as $obra) {
        $respuesta->assertSee($obra->titulo)->assertSee($obra->url(), false);
    }
    $respuesta->assertSee('Soy Fernando Delgado');
});

test('la galería, Sobre mí y Contacto se abren', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/galeria', '/galeria?estilo=acuarela&categoria=paisaje&q=casa', '/galeria?estilo=no-existe', '/sobre-mi', '/contacto']);

test('cada obra tiene su ficha con título, técnica, medidas y precio', function () {
    foreach (app(Catalogo::class)->todas() as $obra) {
        $this->get("/obras/{$obra->slug}")
            ->assertOk()
            ->assertSee($obra->titulo)
            ->assertSee($obra->tecnica->etiqueta())
            ->assertSee($obra->medidas())
            ->assertSee($obra->precioTexto())
            ->assertSee(route('paginas.contacto', ['obra' => $obra->slug]), false);
    }
});

test('una obra que no existe da 404', function () {
    $this->get('/obras/no-existe')->assertNotFound()->assertSee('Esta página no existe');
});

test('la API de la galería da todas las obras en el orden del fichero', function () {
    $slugs = app(Catalogo::class)->todas()->pluck('slug')->all();

    $this->getJson('/api/obras')
        ->assertOk()
        ->assertHeader('ETag')
        ->assertJsonCount(count($slugs), 'data')
        ->assertJsonPath('data.0.slug', $slugs[0])
        ->assertJsonStructure(['data' => [['slug', 'titulo', 'tecnica', 'tecnica_texto', 'tema', 'tema_texto', 'medidas',
            'precio_texto', 'vendida', 'imagen_url', 'srcset', 'url']]]);
});

test('la API filtra por técnica, tema y texto (sin tildes ni mayúsculas), con los mismos parámetros que la página', function () {
    $this->getJson('/api/obras?categoria=paisaje')
        ->assertOk()
        ->assertJsonCount(2, 'data');

    $this->getJson('/api/obras?q=MANSION')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', 'mansion-en-el-bosque');

    $this->getJson('/api/obras?estilo=oleo')->assertOk()->assertJsonCount(0, 'data');

    // Igual que en la página, un filtro que no existe se ignora
    $total = app(Catalogo::class)->todas()->count();
    $this->getJson('/api/obras?estilo=no-existe')->assertOk()->assertJsonCount($total, 'data');
    $this->getJson('/api/obras?estilo[]=x')->assertOk()->assertJsonCount($total, 'data');
});

test('las direcciones viejas de la API y /storage no existen', function (string $url) {
    $this->getJson($url)->assertNotFound();
})->with(['/api/products', '/api/products/casa-embrujada', '/storage/x.txt']);

test('el sitemap tiene las páginas y todas las obras', function () {
    $respuesta = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    foreach (app(Catalogo::class)->todas() as $obra) {
        $respuesta->assertSee(route('obras.show', $obra->slug), false);
    }
    foreach (Pagina::todas() as $pagina) {
        $respuesta->assertSee($pagina->url(), false);
    }
});

test('robots.txt apunta al sitemap', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'), false);
});

test('ya no hay login, registro, panel ni presupuestos', function (string $url) {
    $this->get($url)->assertNotFound();
})->with(['/login', '/register', '/password/reset', '/admin', '/admin/obras', '/dashboard', '/profile', '/presupuesto', '/galeria/nuevo']);

test('el menú no enseña nada de cuentas', function () {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('Iniciar sesión')
        ->assertDontSee('Mis presupuestos')
        ->assertSee(route('paginas.contacto'), false);
});

test('un filtro manipulado como lista no rompe la página', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/galeria?estilo[]=x', '/galeria?categoria[]=x', '/galeria?q[]=x', '/contacto?obra[]=x']);

test('todas las respuestas llevan las cabeceras de seguridad', function () {
    $this->get('/')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Content-Security-Policy');
});

test('la portada enseña el carrusel de talleres con sus fotos', function () {
    $talleres = Taller::vigentes();

    expect($talleres)->not->toBeEmpty();

    $respuesta = $this->get('/')->assertOk()->assertSee('data-carrusel', false);
    foreach ($talleres as $taller) {
        $respuesta->assertSee($taller->titulo)->assertSee($taller->imagenUrl(), false);
    }
});

test('cada página de resources/contenido/paginas.php tiene su dirección y sale en el menú y el pie', function () {
    $portada = $this->get('/')->assertOk();

    foreach (Pagina::todas() as $pagina) {
        $this->get($pagina->url())->assertOk()->assertSee($pagina->titulo);
        expect(substr_count($portada->getContent(), 'href="'.$pagina->url().'"'))->toBeGreaterThanOrEqual(2);
    }
});
