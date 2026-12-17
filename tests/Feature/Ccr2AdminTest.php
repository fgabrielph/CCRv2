<?php

use App\Models\User;

test('CCR2 administrator with screen grant can access admin placeholder', function () {
    grantCcr2Screen('SMD');
    grantCcr2Admin('TEST.USER');
    $id = createErmUser(['USERID' => 'TEST.USER', 'ERMGRP' => 'SMD']);

    $this->actingAs(User::find($id))
        ->get('/ccr/admin')
        ->assertOk()
        ->assertSee('CCR2 admin placeholder');
});

test('non-administrator with screen grant is forbidden from admin placeholder', function () {
    grantCcr2Screen('SMD');
    $id = createErmUser(['USERID' => 'TEST.USER', 'ERMGRP' => 'SMD']);

    $this->actingAs(User::find($id))
        ->get('/ccr/admin')
        ->assertForbidden();
});

test('administrator without screen grant is forbidden from admin placeholder', function () {
    grantCcr2Admin('TEST.USER');
    $id = createErmUser(['USERID' => 'TEST.USER', 'ERMGRP' => 'WHSE']);

    $this->actingAs(User::find($id))
        ->get('/ccr/admin')
        ->assertForbidden();
});

test('guest is redirected to login when accessing admin placeholder', function () {
    $this->get('/ccr/admin')->assertRedirect('/login');
});

test('command adds an active ERM user as CCR2 administrator', function () {
    createErmUser(['USERID' => 'TEST.USER', 'STATUS' => 1]);

    $this->artisan('ccr2:admin', ['USERID' => 'TEST.USER'])
        ->assertSuccessful();

    $this->assertDatabaseHas('ccr2_admins', ['USERID' => 'TEST.USER'], 'app');
});

test('command rejects an inactive ERM user', function () {
    createErmUser(['USERID' => 'TEST.USER', 'STATUS' => 0]);

    $this->artisan('ccr2:admin', ['USERID' => 'TEST.USER'])
        ->assertFailed();

    $this->assertDatabaseMissing('ccr2_admins', ['USERID' => 'TEST.USER'], 'app');
});

test('command rejects an unknown ERM user', function () {
    $this->artisan('ccr2:admin', ['USERID' => 'NOBODY'])
        ->assertFailed();

    $this->assertDatabaseMissing('ccr2_admins', ['USERID' => 'NOBODY'], 'app');
});

test('command removes a CCR2 administrator', function () {
    createErmUser(['USERID' => 'TEST.USER', 'STATUS' => 1]);
    grantCcr2Admin('TEST.USER');

    $this->artisan('ccr2:admin', ['USERID' => 'TEST.USER', '--remove' => true])
        ->assertSuccessful();

    $this->assertDatabaseMissing('ccr2_admins', ['USERID' => 'TEST.USER'], 'app');
});
