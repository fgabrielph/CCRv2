<?php

use App\Models\User;

test('user with granted ERM group can access CCR2', function () {
    grantCcr2Screen('SMD');
    $id = createErmUser(['ERMGRP' => 'SMD']);

    $this->actingAs(User::find($id))
        ->get('/ccr')
        ->assertOk()
        ->assertSee('CCR2 placeholder');
});

test('user without granted ERM group is forbidden from CCR2', function () {
    grantCcr2Screen('SMD');
    $id = createErmUser(['ERMGRP' => 'WHSE']);

    $this->actingAs(User::find($id))
        ->get('/ccr')
        ->assertForbidden();
});

test('ERM group grant match is case-sensitive', function () {
    grantCcr2Screen('SMD');
    $id = createErmUser(['ERMGRP' => 'smd']);

    $this->actingAs(User::find($id))
        ->get('/ccr')
        ->assertForbidden();
});

test('CCR2 screen code grant match is case-sensitive', function () {
    grantCcr2Screen('SMD', 'ccr.php?ttype=2');
    $id = createErmUser(['ERMGRP' => 'SMD']);

    $this->actingAs(User::find($id))
        ->get('/ccr')
        ->assertForbidden();
});

test('user with empty ERM group is forbidden from CCR2', function () {
    grantCcr2Screen('');
    $id = createErmUser(['ERMGRP' => null]);

    $this->actingAs(User::find($id))
        ->get('/ccr')
        ->assertForbidden();
});
