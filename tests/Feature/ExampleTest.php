<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('shows login and registration links on the welcome page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Log in')
        ->assertSee('Register');
});
