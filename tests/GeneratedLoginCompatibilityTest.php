<?php

use Saloon\Enums\Method;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Response;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Auth\CreateLogin;
use Splicewire\Client\Requests\Auth\Login;

test('the no-argument Login alias accepts credentials merged into its body before sending', function () {
    $credentials = ['email' => 'fixture@example.test', 'password' => 'fixture-password'];
    $mock = new MockClient([MockResponse::make(['token' => 'fixture-token'])]);
    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);
    $request = new Login;
    $request->body()->merge($credentials);

    $response = $connector->send($request);

    expect($response)->toBeInstanceOf(Response::class)
        ->and($response->json('token'))->toBe('fixture-token');
    $mock->assertSentCount(1);
    $mock->assertSent(fn ($sent): bool => $sent instanceof CreateLogin
        && $sent->getMethod() === Method::POST
        && $sent->resolveEndpoint() === '/api/v1/login');
    expect(json_decode((string) $mock->getLastPendingRequest()->body(), true, flags: JSON_THROW_ON_ERROR))
        ->toBe($credentials);
});

test('the generated login facade serializes the credentials array as top-level JSON fields', function () {
    $credentials = ['email' => 'fixture@example.test', 'password' => 'fixture-password', 'remember' => true];
    $mock = new MockClient([MockResponse::make(['token' => 'fixture-token'])]);
    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    $response = $connector->auth()->login($credentials);

    expect($response)->toBeInstanceOf(Response::class)
        ->and($response->json('token'))->toBe('fixture-token');
    $mock->assertSentCount(1);
    $mock->assertSent(fn ($request): bool => $request instanceof CreateLogin
        && $request->getMethod() === Method::POST
        && $request->resolveEndpoint() === '/api/v1/login');
    expect(json_decode((string) $mock->getLastPendingRequest()->body(), true, flags: JSON_THROW_ON_ERROR))
        ->toBe($credentials);
});

test('the no-argument login facade sends an empty body and exposes the raw unauthorized response', function () {
    $refusal = ['message' => 'Unauthenticated.'];
    $mock = new MockClient([MockResponse::make($refusal, 401)]);
    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    $response = $connector->auth()->login();

    expect($response)->toBeInstanceOf(Response::class)
        ->and($response->status())->toBe(401)
        ->and($response->json())->toBe($refusal);
    $mock->assertSentCount(1);
    $mock->assertSent(fn ($request): bool => $request instanceof CreateLogin
        && $request->getMethod() === Method::POST
        && $request->resolveEndpoint() === '/api/v1/login');
    expect($mock->getLastPendingRequest()->body()->all())->toBe([]);
});
