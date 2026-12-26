<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

// La frase del día de la portada viene de un servicio externo, que aquí se simula

beforeEach(fn () => Cache::flush());

test('da la frase del día y la guarda para no volver a pedirla', function () {
    Http::fake(['*' => Http::response(['phrase' => 'Pinta lo que ves', 'author' => 'Anónimo'])]);

    $this->getJson('/frase-proxy')->assertOk()->assertJson(['phrase' => 'Pinta lo que ves']);
    $this->getJson('/frase-proxy')->assertOk()->assertJson(['phrase' => 'Pinta lo que ves']);

    Http::assertSentCount(1);
});

test('si el servicio falla o no trae frase, responde 503', function (array $cuerpo, int $estado) {
    Http::fake(['*' => Http::response($cuerpo, $estado)]);

    $this->getJson('/frase-proxy')->assertStatus(503);
})->with([
    'servicio caído' => [[], 500],
    'respuesta sin frase' => [['author' => 'Anónimo'], 200],
]);

test('si no hay conexión con el servicio, responde 503 sin romper la web', function () {
    Http::fake(['*' => Http::failedConnection()]);

    $this->getJson('/frase-proxy')->assertStatus(503);
});

test('tras un fallo no se vuelve a llamar al servicio hasta pasados unos minutos', function () {
    Http::fake(['*' => Http::response([], 500)]);

    $this->getJson('/frase-proxy')->assertStatus(503);
    $this->getJson('/frase-proxy')->assertStatus(503);
    Http::assertSentCount(1);

    $this->travel(11)->minutes();
    $this->getJson('/frase-proxy')->assertStatus(503);
    Http::assertSentCount(2);
});

test('no se fía de lo que mande el servicio', function (mixed $frase) {
    Http::fake(['*' => Http::response(['phrase' => $frase, 'extra' => 'x'])]);

    $this->getJson('/frase-proxy')->assertStatus(503);
})->with(['lista' => [['a']], 'texto enorme' => [str_repeat('a', 501)]]);
