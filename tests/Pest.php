<?php

use Splicewire\Client\Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
*/
// safeLoad() so the unit suite runs without a .env (only the live
// ConnectionTest needs real credentials); load() would throw otherwise.
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__.'/../');
$dotenv->safeLoad();

uses(TestCase::class)->in('.');

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
*/
