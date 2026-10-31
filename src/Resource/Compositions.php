<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\AugmentationDispatchData;
use Splicewire\Client\Data\AugmentationRunData;
use Splicewire\Client\Data\Composition;
use Splicewire\Client\Data\ExportResult;
use Splicewire\Client\Data\NotationDispatchData;
use Splicewire\Client\Data\NotationRunData;
use Splicewire\Client\Data\StructuredExport;
use Splicewire\Client\Exceptions\AugmentationErrorDataException;
use Splicewire\Client\Requests\Compositions\AugmentationComposition;
use Splicewire\Client\Requests\Compositions\AugmentComposition;
use Splicewire\Client\Requests\Compositions\CreateComposition;
use Splicewire\Client\Requests\Compositions\GenerateComposition;
use Splicewire\Client\Requests\Compositions\GetComposition;
use Splicewire\Client\Requests\Compositions\NotateComposition;
use Splicewire\Client\Requests\Compositions\NotationComposition;
use Splicewire\Client\Requests\Compositions\PublishComposition;
use Splicewire\Client\Requests\Compositions\RenderComposition;
use Splicewire\Client\Requests\Compositions\UpdateComposition;
use Splicewire\Client\Requests\Renderings\ExportComposition;
use Splicewire\Client\Resource;
use Splicewire\Composition\Music\Augmentation\AugmentationErrorData as SpineAugmentationErrorData;

class Compositions extends Resource
{
    public function createComposition(array $payload = []): Response
    {
        return $this->connector->send(new CreateComposition($payload));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function create(array $payload = []): Composition
    {
        return Composition::fromResponse($this->createComposition($payload));
    }

    public function getComposition(string $id): Response
    {
        return $this->connector->send(new GetComposition($id));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function get(string $id): Composition
    {
        return Composition::fromResponse($this->getComposition($id));
    }

    public function render(string $id): Composition
    {
        return $this->get($id);
    }

    public function updateComposition(string $id, array $payload = []): Response
    {
        return $this->connector->send(new UpdateComposition($id, $payload));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function update(string $id, array $payload = []): Composition
    {
        return Composition::fromResponse($this->updateComposition($id, $payload));
    }

    public function generateComposition(string $id, array $options = []): Response
    {
        return $this->connector->send(new GenerateComposition($id, $options));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function generate(string $id, array $options = []): Composition
    {
        return Composition::fromResponse($this->generateComposition($id, $options));
    }

    public function publishComposition(string $id, ?string $format = 'html'): Response
    {
        return $this->connector->send(new PublishComposition($id, $format));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function publish(string $id, ?string $format = 'html'): Composition
    {
        return Composition::fromResponse($this->publishComposition($id, $format));
    }

    public function exportComposition(string $id, ?string $format = 'html'): Response
    {
        return $this->connector->send(new ExportComposition($id, $format));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function export(string $id, ?string $format = 'html'): ExportResult
    {
        return ExportResult::fromResponse($this->exportComposition($id, $format));
    }

    public function exportStructuredResponse(string $id): Response
    {
        return $this->connector->send(new ExportComposition($id, 'structured'));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function exportStructured(string $id): StructuredExport
    {
        return StructuredExport::fromResponse($this->exportStructuredResponse($id));
    }

    public function triggerRenderComposition(
        string $id,
        ?array $webhook = null,
        ?array $preparedVideo = null,
        ?string $expectedHead = null,
        ?string $requestToken = null,
    ): Response {
        return $this->connector->send(new RenderComposition($id, $webhook, $preparedVideo, $expectedHead, $requestToken));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function triggerRender(
        string $id,
        ?array $webhook = null,
        ?array $preparedVideo = null,
        ?string $expectedHead = null,
        ?string $requestToken = null,
    ): Composition {
        return Composition::fromResponse($this->triggerRenderComposition($id, $webhook, $preparedVideo, $expectedHead, $requestToken));
    }

    public function notateComposition(string $id, array $request = []): Response
    {
        return $this->connector->send(new NotateComposition($id, $request, true));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function notate(string $id, array $request = []): NotationDispatchData
    {
        return NotationDispatchData::fromResponse($this->notateComposition($id, $request));
    }

    public function notationComposition(string $id, ?string $requestDigest = null, ?string $binding = null): Response
    {
        return $this->connector->send(new NotationComposition($id, $requestDigest, $binding));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function notation(string $id, ?string $requestDigest = null, ?string $binding = null): NotationRunData
    {
        return NotationRunData::fromResponse($this->notationComposition($id, $requestDigest, $binding));
    }

    public function augmentComposition(string $id, array $brief): Response
    {
        return $this->connector->send(new AugmentComposition($id, $brief, true));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function augment(string $id, array $brief): AugmentationDispatchData
    {
        $response = $this->augmentComposition($id, $brief);
        if ($response->status() === 422) {
            $body = $response->json();
            if (is_array($body) && array_key_exists('code', $body) && array_key_exists('detail', $body) && array_key_exists('stage', $body) && array_key_exists('attempts', $body) && array_key_exists('refusal_reason', $body) && array_key_exists('members', $body)) {
                try {
                    $error = SpineAugmentationErrorData::from($body);
                } catch (\Throwable) {
                    $error = null;
                }
                if ($error !== null) {
                    throw new AugmentationErrorDataException($response, $error, 422);
                }
            }
        }

        return AugmentationDispatchData::fromResponse($response);
    }

    public function augmentationComposition(
        string $id,
        ?string $briefDigest = null,
        ?string $bindingRevision = null,
    ): Response {
        return $this->connector->send(new AugmentationComposition($id, $briefDigest, $bindingRevision));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function augmentation(
        string $id,
        ?string $briefDigest = null,
        ?string $bindingRevision = null,
    ): AugmentationRunData {
        $response = $this->augmentationComposition($id, $briefDigest, $bindingRevision);
        if ($response->status() === 422) {
            $body = $response->json();
            if (is_array($body) && array_key_exists('code', $body) && array_key_exists('detail', $body) && array_key_exists('stage', $body) && array_key_exists('attempts', $body) && array_key_exists('refusal_reason', $body) && array_key_exists('members', $body)) {
                try {
                    $error = SpineAugmentationErrorData::from($body);
                } catch (\Throwable) {
                    $error = null;
                }
                if ($error !== null) {
                    throw new AugmentationErrorDataException($response, $error, 422);
                }
            }
        }

        return AugmentationRunData::fromResponse($response);
    }
}
