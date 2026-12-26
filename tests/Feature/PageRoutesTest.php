<?php

use App\Models\Buku;
use App\Models\User;

beforeEach(function () {
    /** @var \Tests\TestCase $this */
    $this->seed();
});

test('route beranda returns success and contains navbar and heading 1', function () {
    /** @var \Tests\TestCase $this */
    $this->actingAs(User::first());

    $response = $this->get('/beranda');

    $response->assertStatus(200);
    $response->assertSee('Perpusda Sleman');
    $response->assertSee('Ini adalah beranda');
});

test('route buku returns success and contains navbar and heading 1', function () {
    /** @var \Tests\TestCase $this */
    $this->actingAs(User::factory()->create());

    $response = $this->get('/buku');

    $response->assertStatus(200);
    $response->assertSee('Perpusda Sleman');
    $response->assertSee('Ini adalah buku');
    $response->assertSee(e(Buku::latest()->orderByDesc('id')->first()->judul), false);
});

test('route tentang-kami returns success and contains navbar and heading 1', function () {
    /** @var \Tests\TestCase $this */
    $this->actingAs(User::factory()->create());

    $response = $this->get('/tentang-kami');

    $response->assertStatus(200);
    $response->assertSee('Perpusda Sleman');
    $response->assertSee('Ini adalah tentang kami');
});