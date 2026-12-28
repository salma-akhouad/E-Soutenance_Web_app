<?php

test('password recovery routes are disabled', function () {
    foreach (['password.request', 'password.email', 'password.reset', 'password.store'] as $name) {
        expect(\Illuminate\Support\Facades\Route::has($name))->toBeFalse();
    }

    $this->get('/forgot-password')->assertNotFound();
    $this->get('/reset-password/example')->assertNotFound();
});
