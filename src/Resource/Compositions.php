<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\Composition;
use Splicewire\Client\Data\ExportResult;
use Splicewire\Client\Requests\Compositions\CreateComposition;
use Splicewire\Client\Requests\Compositions\ExportComposition;
use Splicewire\Client\Requests\Compositions\GenerateComposition;
use Splicewire\Client\Requests\Compositions\GetComposition;
use Splicewire\Client\Requests\Compositions\PublishComposition;
use Splicewire\Client\Requests\Compositions\RenderComposition;
use Splicewire\Client\Requests\Compositions\UpdateComposition;
use Splicewire\Client\Resource;
use Splicewire\Composition\Io\StructuredExport;

class Compositions extends Resource
{
    public function getComposition(string $id): Response
    {
        return $this->connector->send(new GetComposition($id));
    }

    /**
     * Typed view over the `{data: {...}}` envelope.
     */
    public function get(string $id): Composition
    {
        return Composition::fromResponse($this->getComposition($id));
    }

    /**
     * Create a Composition — `{profile, title, status?, slots?, metadata?, order?,
     * cells?}`; inline cells ride the profile's intake composer (typed through the
     * host Kind registry, upserted by canonical cell_key).
     *
     * @param  array<string, mixed>  $payload
     */
    public function createComposition(array $payload): Response
    {
        return $this->connector->send(new CreateComposition($payload));
    }

    /**
     * Typed create over the `{data: {...}}` envelope.
     *
     * @param  array<string, mixed>  $payload
     */
    public function create(array $payload): Composition
    {
        return Composition::fromResponse($this->createComposition($payload));
    }

    /**
     * Update a Composition over the same profile-blind body as create.
     *
     * @param  array<string, mixed>  $payload
     */
    public function updateComposition(string $id, array $payload): Response
    {
        return $this->connector->send(new UpdateComposition($id, $payload));
    }

    /**
     * Typed update over the `{data: {...}}` envelope.
     *
     * @param  array<string, mixed>  $payload
     */
    public function update(string $id, array $payload): Composition
    {
        return Composition::fromResponse($this->updateComposition($id, $payload));
    }

    /**
     * Schema-driven, grounded generation of an existing Composition's cells
     * (POST /api/v1/splice/compositions/{id}/generate). Synchronous — returns once the engine
     * has generated and persisted the cells.
     *
     * @param  array<string, mixed>  $options
     */
    public function generateComposition(string $id, array $options = []): Response
    {
        return $this->connector->send(new GenerateComposition($id, $options));
    }

    /**
     * Typed generate over the `{data: {...}}` envelope — the composition with its
     * freshly generated cells + cost-of-goods.
     *
     * @param  array<string, mixed>  $options
     */
    public function generate(string $id, array $options = []): Composition
    {
        return Composition::fromResponse($this->generateComposition($id, $options));
    }

    /**
     * Trigger the whole-composition generative render (async).
     */
    public function triggerRenderComposition(string $id): Response
    {
        return $this->connector->send(new RenderComposition($id));
    }

    /**
     * Typed render trigger — returns immediately with `renderStatus: "pending"`;
     * poll {@see render()} (or ride the webhook sync-down) for the terminal state.
     */
    public function triggerRender(string $id): Composition
    {
        return Composition::fromResponse($this->triggerRenderComposition($id));
    }

    /**
     * Read the render state/result — the same composition read as {@see get()};
     * the caller reads `renderStatus` (pending|completed|failed) and `render`
     * (artifact + stems on success, error detail on failure) off the DTO.
     */
    public function render(string $id): Composition
    {
        return $this->get($id);
    }

    public function publishComposition(string $id, string $format = 'html'): Response
    {
        return $this->connector->send(new PublishComposition($id, $format));
    }

    /**
     * Returns the RAW deliverable body (html|markdown|raw), not a JSON envelope.
     */
    public function exportComposition(string $id, string $format = 'html'): Response
    {
        return $this->connector->send(new ExportComposition($id, $format));
    }

    /**
     * Typed export — the raw deliverable body paired with its content type.
     */
    public function export(string $id, string $format = 'html'): ExportResult
    {
        return ExportResult::fromResponse($this->exportComposition($id, $format));
    }

    /**
     * Typed structured export (ADR-0041): the filled schema as JSON — the
     * host-supplied generation schema echoed back alongside the generated
     * `{type, fields, groundingTokens}` nodes the antenna renders itself.
     */
    public function exportStructured(string $id): StructuredExport
    {
        $response = $this->exportComposition($id, 'structured');
        $decoded = json_decode($response->body(), true);

        return StructuredExport::fromArray(is_array($decoded) ? $decoded : []);
    }

    /*
     * TODO(antenna read API): there is no page/site published-read endpoint on the
     * Splicewire tenant API yet (no pages()/sites() resource). A BFF/relay layer +
     * published-read client are blocked on splicewire-app shipping the page/site CMS
     * read API. Do not add pages()/sites() here until that exists.
     */
}
