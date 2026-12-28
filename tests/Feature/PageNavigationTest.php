<?php

use App\Models\User;

test('menu navigation returns an uncached page fragment for an authorized user', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)->withHeader('X-Siakad-Navigation', '1')->get(route('admin.pengguna.index'));

    $response->assertOk()->assertSee('data-ui-shell', false)->assertSee('data-ui-page-scripts', false)->assertDontSee('<!DOCTYPE html>', false)->assertDontSee('id="sidebar"', false);
    expect($response->baseResponse->headers->hasCacheControlDirective('no-store'))->toBeTrue();
    expect($response->baseResponse->getVary())->toContain('X-Siakad-Navigation');
});

test('direct page visits still return the full dashboard shell', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get(route('admin.pengguna.index'))
        ->assertOk()->assertSee('<!DOCTYPE html>', false)->assertSee('id="sidebar"', false)->assertSee('data-ui-shell', false);
});

test('page fragment requests still require authentication', function () {
    $this->withHeader('X-Siakad-Navigation', '1')->get(route('admin.pengguna.index'))->assertRedirect(route('login'));
});

test('page fragment requests cannot bypass role authorization', function () {
    $parent = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($parent)->withHeader('X-Siakad-Navigation', '1')->get(route('admin.pengguna.index'))->assertForbidden();
});
