<?php

test('pendaftaran mandiri tidak tersedia', function () {
    $this->get('/register')->assertNotFound();
    $this->post('/register', [])->assertNotFound();
});

test('reset password mandiri tidak tersedia, hubungi admin', function () {
    $this->get('/forgot-password')->assertNotFound();
    $this->post('/forgot-password', [])->assertNotFound();
    $this->get('/reset-password/token-contoh')->assertNotFound();
    $this->post('/reset-password', [])->assertNotFound();
});
