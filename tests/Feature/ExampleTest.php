<?php

test('the root redirects to the default locale', function () {
    $this->get('/')->assertStatus(301)->assertRedirect('/it');
});

test('the application returns a successful response', function () {
    $this->withoutVite();

    $this->get('/it')->assertStatus(200);
});
