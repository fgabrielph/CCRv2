<?php

namespace Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.connections.prd' => array_merge(config('database.connections.prd'), [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ]),
        ]);

        DB::purge('prd');
        DB::connection('prd')->statement("ATTACH DATABASE ':memory:' AS prd");

        Schema::connection('prd')->create('prd.ZPR_USERS', function (Blueprint $table) {
            $table->increments('ID');
            $table->string('MANDT')->default('888');
            $table->string('USERID');
            $table->string('PWD')->nullable();
            $table->integer('STATUS')->default(1);
            $table->string('FNAME')->nullable();
            $table->string('LNAME')->nullable();
            $table->string('MNAME')->nullable();
            $table->string('ERMGRP')->nullable();
            $table->integer('OMSLEVEL')->nullable();
            $table->string('PERNR')->nullable();
            $table->string('LGORT')->nullable();
            $table->string('WERKS')->nullable();
        });

        Schema::connection('prd')->create('prd.ZPR_ERMGRP', function (Blueprint $table) {
            $table->string('GRP', 50);
            $table->string('SCODE', 150);
        });

        Schema::connection('app')->create('ccr2_admins', function (Blueprint $table) {
            $table->string('USERID', 50)->primary();
            $table->timestamps();
        });
    }
}
