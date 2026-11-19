<?php

/**
 * Music-render-wire slice 04 — typed client requests for the render wire.
 * Mocked payloads mirror the platform contract pinned by the platform suite
 * (splicewire-app tests/Feature/Composition/MusicRenderWireTest.php): trigger
 * responds immediately with the composition envelope at renderStatus pending;
 * the composition read carries `renderStatus` + `render` (artifact/stems/
 * mixed_stems/completed_at on success, error/detail/failed_at on failure);
 * create/update carry the profile-blind intake body with inline cells; the
 * fragments attach seam surfaces the media uuid cells reference.
 */

use Saloon\Data\MultipartValue;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\Data\Composition;
use Splicewire\Client\Data\MediaRef;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Compositions\CreateComposition;
use Splicewire\Client\Requests\Compositions\GetComposition;
use Splicewire\Client\Requests\Compositions\RenderComposition;
use Splicewire\Client\Requests\Compositions\UpdateComposition;
use Splicewire\Client\Requests\Fragments\CreateAttach;

function renderWireConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

test('compositions()->triggerRender posts to the render endpoint and returns the pending composition', function () {
    $connector = renderWireConnector([
        RenderComposition::class => MockResponse::make([
            'data' => [
                'id' => 'comp-1',
                'profile' => 'music',
                'title' => 'Wire Tracer Song',
                'status' => 'draft',
                'renderStatus' => 'pending',
                'render' => null,
            ],
        ], 200),
    ]);

    $composition = $connector->compositions()->triggerRender('comp-1');

    expect($composition)->toBeInstanceOf(Composition::class)
        ->and($composition->id)->toBe('comp-1')
        ->and($composition->renderStatus)->toBe('pending')
        ->and($composition->render)->toBeNull();

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof RenderComposition
        && $request->resolveEndpoint() === '/splice/tower/compositions/comp-1/render');
});

test('compositions()->render hydrates the completed render: artifact target, stems, provenance keys', function () {
    $connector = renderWireConnector([
        GetComposition::class => MockResponse::make([
            'data' => [
                'id' => 'comp-1',
                'profile' => 'music',
                'status' => 'draft',
                'renderStatus' => 'completed',
                'render' => [
                    'artifact' => ['target_url' => 'file:///mixes/comp-1.wav'],
                    'stems' => [
                        ['cell_id' => 'cell-1', 'cell_key' => 'comp-1/vocal/verse', 'lane' => 'vocal', 'target_url' => 'file:///stems/comp-1/vocal/verse.wav'],
                        ['cell_id' => 'cell-2', 'cell_key' => 'comp-1/melody-guide/verse', 'lane' => 'melody-guide', 'target_url' => 'file:///stems/comp-1/melody-guide/verse.wav'],
                    ],
                    'mixed_stems' => 2,
                    'completed_at' => '2026-07-10T12:00:00+00:00',
                ],
            ],
        ], 200),
    ]);

    $composition = $connector->compositions()->render('comp-1');

    expect($composition->renderStatus)->toBe('completed')
        ->and($composition->render['artifact']['target_url'])->toBe('file:///mixes/comp-1.wav')
        ->and($composition->render['stems'])->toHaveCount(2)
        ->and($composition->render['stems'][0]['cell_key'])->toBe('comp-1/vocal/verse')
        ->and($composition->render['stems'][0]['lane'])->toBe('vocal')
        ->and($composition->render['mixed_stems'])->toBe(2);

    // render() is the composition read, not a second endpoint.
    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof GetComposition
        && $request->resolveEndpoint() === '/splice/tower/compositions/comp-1');
});

test('compositions()->render hydrates the failed render: error detail, no artifact', function () {
    $connector = renderWireConnector([
        GetComposition::class => MockResponse::make([
            'data' => [
                'id' => 'comp-1',
                'profile' => 'music',
                'status' => 'draft',
                'renderStatus' => 'failed',
                'render' => [
                    'error' => 'render_failed',
                    'detail' => '1 of 2 cell(s) failed to render; the mix was not attempted.',
                    'failed_at' => '2026-07-10T12:00:00+00:00',
                ],
            ],
        ], 200),
    ]);

    $composition = $connector->compositions()->render('comp-1');

    expect($composition->renderStatus)->toBe('failed')
        ->and($composition->render['error'])->toBe('render_failed')
        ->and($composition->render['detail'])->not->toBeNull()
        ->and($composition->render['artifact'] ?? null)->toBeNull();
});

test('renderStatus and render default safely when the composition was never rendered', function () {
    $composition = Composition::fromArray(['id' => 'comp-2', 'status' => 'draft']);

    expect($composition->renderStatus)->toBeNull()
        ->and($composition->render)->toBeNull();
});

test('compositions()->create sends the documented create-with-cells body and hydrates the envelope', function () {
    $payload = [
        'profile' => 'music',
        'title' => 'Wire Tracer Song',
        'metadata' => [
            'tempo_map' => [['at_bar' => 0, 'bpm' => 96]],
            'meter_map' => [['at_bar' => 0, 'time_sig' => '4/4']],
        ],
        'cells' => [
            [
                'lane' => 'vocal',
                'slots' => ['lyric' => 'we ride at dawn', 'melody_ref' => 'media-uuid-1', 'section' => 'verse', 'bar' => 0, 'bars' => 8],
            ],
            [
                'lane' => 'melody-guide',
                'slots' => ['melody_ref' => 'media-uuid-1', 'section' => 'verse', 'bar' => 0, 'bars' => 8],
            ],
        ],
    ];

    $connector = renderWireConnector([
        CreateComposition::class => MockResponse::make([
            'data' => [
                'id' => 'comp-1',
                'profile' => 'music',
                'title' => 'Wire Tracer Song',
                'status' => 'draft',
            ],
        ], 200),
    ]);

    $composition = $connector->compositions()->create($payload);

    expect($composition->id)->toBe('comp-1')
        ->and($composition->profile)->toBe('music')
        ->and($composition->title)->toBe('Wire Tracer Song');

    $connector->getMockClient()->assertSent(function ($request) use ($payload): bool {
        return $request instanceof CreateComposition
            && $request->resolveEndpoint() === '/splice/tower/compositions'
            && $request->body()->all() === $payload;
    });
});

test('compositions()->update posts the same body shape to the composition id', function () {
    $payload = [
        'cells' => [
            [
                'lane' => 'vocal',
                'slots' => ['lyric' => 'we ride at dawn', 'melody_ref' => 'media-uuid-1', 'section' => 'verse', 'bar' => 0, 'bars' => 8, 'cell_key' => 'comp-1/vocal/verse'],
            ],
        ],
    ];

    $connector = renderWireConnector([
        UpdateComposition::class => MockResponse::make([
            'data' => ['id' => 'comp-1', 'profile' => 'music', 'status' => 'draft'],
        ], 200),
    ]);

    $composition = $connector->compositions()->update('comp-1', $payload);

    expect($composition->id)->toBe('comp-1');

    $connector->getMockClient()->assertSent(function ($request) use ($payload): bool {
        return $request instanceof UpdateComposition
            && $request->resolveEndpoint() === '/splice/tower/compositions/comp-1'
            && $request->body()->all() === $payload;
    });
});

test('fragments()->attach uploads multipart `file` and parses the media uuid off data.media.0', function () {
    $connector = renderWireConnector([
        CreateAttach::class => MockResponse::make([
            'data' => [
                'id' => 'frag-1',
                'name' => 'verse-guide.mid',
                'media' => [
                    [
                        'uuid' => '9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d',
                        'file_name' => 'verse-guide.mid',
                        'mime_type' => 'audio/midi',
                        'original_url' => 'https://tenant.app.splicewire.test/media/1/verse-guide.mid',
                    ],
                ],
            ],
        ], 200),
    ]);

    $media = $connector->fragments()->attach('midi-bytes', 'verse-guide.mid');

    expect($media)->toBeInstanceOf(MediaRef::class)
        ->and($media->uuid)->toBe('9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d')
        ->and($media->fileName)->toBe('verse-guide.mid')
        ->and($media->contentUrl)->toBe('https://tenant.app.splicewire.test/media/1/verse-guide.mid')
        ->and($media->attributes['mime_type'])->toBe('audio/midi');

    $connector->getMockClient()->assertSent(function ($request): bool {
        if (! $request instanceof CreateAttach || $request->resolveEndpoint() !== '/splice/tower/fragments/attach') {
            return false;
        }

        $parts = $request->body()->all();
        $file = $parts[0] ?? null;

        return $file instanceof MultipartValue
            && $file->name === 'file'
            && $file->filename === 'verse-guide.mid'
            && $file->value === 'midi-bytes';
    });
});
