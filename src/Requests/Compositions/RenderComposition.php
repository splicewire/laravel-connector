<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Render Composition
 *
 * Render the whole composition: an asynchronous job walks every stale cell through the profile's
 * per-cell render, then mixes the results into a single artifact.
 *
 * Returns immediately with a `pending` render state. The terminal state — completed or failed, with
 * the artifact target and per-part provenance — is read back off the composition.
 */
class RenderComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  array<string, mixed>  $webhook  Optional completion or failure callback for music renders, with endpoint and optional bearer token; prepared video uses polling instead.
     * @param  array<string, mixed>  $preparedVideo  Prepared video plan to submit for a video composition.
     * @param  string  $expectedHead  Composition head version used to prepare the video plan; submission is refused if the head has changed.
     * @param  string  $requestToken  Caller UUID identifying a music render request so a repeated submission can reconcile the same run.
     */
    public function __construct(
        protected string $id,
        protected ?array $webhook = null,
        protected ?array $preparedVideo = null,
        protected ?string $expectedHead = null,
        protected ?string $requestToken = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/render";
    }

    protected function defaultBody(): array
    {
        return [
            'webhook' => $this->webhook,
            'preparedVideo' => $this->preparedVideo,
            'expectedHead' => $this->expectedHead,
            'requestToken' => $this->requestToken,
        ];
    }
}
