<?php

it('mengarahkan halaman pertama ke login', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});
