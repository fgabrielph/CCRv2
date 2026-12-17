<?php

use App\Models\User;

test('login page renders the Phoenix guest shell', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('assets/css/theme.min.css')
        ->assertSee('Sign In');
});

test('CCR2 page renders the Phoenix app shell with a CSRF logout form', function () {
    grantCcr2Screen('SMD');
    $id = createErmUser(['ERMGRP' => 'SMD']);

    $this->actingAs(User::find($id))
        ->get('/ccr')
        ->assertOk()
        ->assertSee('CCR2 placeholder')
        ->assertSee('Sign out')
        ->assertSee('action="'.route('logout').'"', false)
        ->assertSee('name="_token"', false);
});

test('CCR2 admin page renders the Phoenix app shell with a CSRF logout form', function () {
    grantCcr2Screen('SMD');
    grantCcr2Admin('TEST.USER');
    $id = createErmUser(['ERMGRP' => 'SMD']);

    $this->actingAs(User::find($id))
        ->get('/ccr/admin')
        ->assertOk()
        ->assertSee('CCR2 admin placeholder')
        ->assertSee('Sign out')
        ->assertSee('action="'.route('logout').'"', false)
        ->assertSee('name="_token"', false);
});
