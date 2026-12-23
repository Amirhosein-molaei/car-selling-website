<?php

test('the header uses app routes instead of static html files', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertDontSee('href="index.html"', false);
    $response->assertDontSee('href="about.html"', false);
    $response->assertDontSee('href="index.html#sell"', false);
    $response->assertDontSee('href="index.html#services"', false);
    $response->assertSee('href="'.route('home').'"', false);
});

test('the header links jump to sections on the main page', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('href="'.route('home').'#featured"', false);
    $response->assertSee('href="'.route('home').'#sell"', false);
    $response->assertSee('href="'.route('home').'#services"', false);
    $response->assertSee('href="'.route('home').'#about"', false);
    $response->assertDontSee('href="'.route('dashboard.cars').'"', false);
    $response->assertDontSee('href="'.route('dashboard.car-create').'"', false);
});
