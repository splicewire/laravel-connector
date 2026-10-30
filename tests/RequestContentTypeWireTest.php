<?php

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Psr\Http\Message\RequestInterface;
use Splicewire\Client\Requests\Compositions\UpdateComposition;
use Splicewire\Client\SplicewireConnector;

/**
 * music-lift x01 — the Content-Type each request carries ON THE WIRE. Each body trait (HasJsonBody, HasMultipartBody) boots
 * its own Content-Type, and saloon merges the connector's default headers over it afterwards, so a connector-wide
 * `Content-Type: application/json` relabelled every multipart upload as JSON and the platform answered `fragments()->attach()`
 * with 422 "The file field is required." (evidence 08-commit-render-stop.md, step 1).
 *
 * MockClient short-circuits before the PSR request is built, so these tests swap Guzzle's handler under the real sender and
 * read the PSR request Guzzle would have put on the socket.
 *
 * @return array{0: SplicewireConnector, 1: ArrayObject<int, array{request: RequestInterface}>}
 */
function wireCapturingConnector(array $responses): array
{
    $history = new ArrayObject;
    $connector = new SplicewireConnector('https://acme.app.splicewire.test', 'my-pat-token', new Repository(new ArrayStore));
    $stack = $connector->sender()->getHandlerStack();
    $stack->setHandler(new MockHandler($responses));
    $stack->push(Middleware::history($history));

    return [$connector, $history];
}

test('fragments()->attach() goes out as multipart/form-data carrying the file part', function () {
    [$connector, $history] = wireCapturingConnector([
        new PsrResponse(201, ['Content-Type' => 'application/json'], json_encode(['data' => [
            'uuid' => '01a18c68-2c4d-71ac-8fdd-298f9eb48a78',
            'url' => 'https://acme.app.splicewire.test/media/guide.mid',
            'mime' => 'audio/midi',
        ]])),
    ]);

    $connector->fragments()->attachMedia('MThd-guide-bytes', 'guide.mid', ['guide']);

    expect($history)->toHaveCount(1);
    $wire = $history[0]['request'];
    $contentTypes = $wire->getHeader('Content-Type');
    $body = (string) $wire->getBody();

    expect($contentTypes)->toHaveCount(1)
        ->and($contentTypes[0])->toStartWith('multipart/form-data; boundary=');

    $boundary = substr($contentTypes[0], strlen('multipart/form-data; boundary='));

    expect($body)->toContain('--'.$boundary)
        ->and($body)->toContain('Content-Disposition: form-data; name="file"; filename="guide.mid"')
        ->and($body)->toContain('MThd-guide-bytes')
        ->and($body)->toContain('name="tags"')
        ->and($wire->getHeaderLine('Accept'))->toBe('application/json')
        ->and($wire->getHeaderLine('Authorization'))->toBe('Bearer my-pat-token');
});

test('a JSON-bodied request still goes out as application/json', function () {
    [$connector, $history] = wireCapturingConnector([
        new PsrResponse(200, ['Content-Type' => 'application/json'], '{"data":{}}'),
    ]);

    $connector->send(new UpdateComposition('01a18c69-93e6-73b0-a0f2-97b8ccaed0a7', ['title' => 'On To Something Here']));

    expect($history)->toHaveCount(1);
    $wire = $history[0]['request'];

    expect($wire->getHeader('Content-Type'))->toBe(['application/json'])
        ->and(json_decode((string) $wire->getBody(), true))->toMatchArray(['title' => 'On To Something Here'])
        ->and($wire->getHeaderLine('Accept'))->toBe('application/json');
});
