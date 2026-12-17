<?php

use App\Models\User;

test('login page renders the login form', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('User ID')
        ->assertSee('Password');
});

test('user logs in with valid credentials', function () {
    $id = createErmUser(['USERID' => 'TEST.USER', 'PWD' => 'secret123']);

    $this->post('/login', [
        'USERID' => 'TEST.USER',
        'password' => 'secret123',
    ])->assertRedirect('/ccr');

    $this->assertAuthenticatedAs(User::find($id));
});

test('user logs in with a lowercase password', function () {
    $id = createErmUser(['USERID' => 'TEST.USER', 'PWD' => 'SECRET123']);

    $this->post('/login', [
        'USERID' => 'TEST.USER',
        'password' => 'secret123',
    ])->assertRedirect('/ccr');

    $this->assertAuthenticatedAs(User::find($id));
});

test('login is rejected with wrong password', function () {
    createErmUser(['USERID' => 'TEST.USER', 'PWD' => 'secret123']);

    $this->from('/login')->post('/login', [
        'USERID' => 'TEST.USER',
        'password' => 'wrong-password',
    ])->assertRedirect('/login')
        ->assertSessionHasErrors(['USERID' => 'Invalid credentials.']);

    $this->assertGuest();
});

test('login is rejected for an inactive user', function () {
    createErmUser(['USERID' => 'TEST.USER', 'PWD' => 'secret123', 'STATUS' => 0]);

    $this->from('/login')->post('/login', [
        'USERID' => 'TEST.USER',
        'password' => 'secret123',
    ])->assertRedirect('/login')
        ->assertSessionHasErrors(['USERID' => 'Invalid credentials.']);

    $this->assertGuest();
});

test('login requires user id and password', function () {
    $this->from('/login')->post('/login', [])
        ->assertRedirect('/login')
        ->assertSessionHasErrors([
            'USERID' => 'Please enter your User ID.',
            'password' => 'Please enter your password.',
        ]);

    $this->assertGuest();
});

test('login is throttled after five failed attempts', function () {
    createErmUser(['USERID' => 'TEST.USER', 'PWD' => 'secret123']);

    foreach (range(1, 5) as $attempt) {
        $this->from('/login')->post('/login', [
            'USERID' => 'TEST.USER',
            'password' => 'wrong-password',
        ]);
    }

    $this->from('/login')->post('/login', [
        'USERID' => 'TEST.USER',
        'password' => 'secret123',
    ])->assertTooManyRequests();
});

test('authenticated user can logout', function () {
    $id = createErmUser();

    $this->actingAs(User::find($id))
        ->post('/logout')
        ->assertRedirect('/login');

    $this->assertGuest();
});

test('guest is redirected to login when accessing CCR2', function () {
    $this->get('/ccr')->assertRedirect('/login');
});
