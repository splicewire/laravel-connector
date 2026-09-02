<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Analysis
 *
 * Task operation `analyze` on the `media` resource (voice-profile 34 / ADR-0211): measure the audio a
 * media uuid holds — the satellite's isolated stem, attached through `fragments/attach` — and answer
 * with the spine's `AnalysisResult`. The dense body comes back BY REFERENCE: `artifactRef` is a platform
 * media uuid holding the analyser's raw sidecar, which {@see DownloadMedium} fetches.
 *
 * Sent with `?async=false` so the Task answers in-band: praat over a stem is seconds, and the caller
 * hands the result straight to its recorder. A run is idempotent per
 * `(media, measurement, analyser, version, params)` at the platform, so a repeated call returns the same
 * sidecar and meters nothing more.
 */
class CreateAnalysis extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the media to analyse.
     * @param  string  $measurement  The capability wanted, e.g. `f0_range` — never the analyser.
     * @param  array<string, mixed>  $params  Opaque per-binding parameters, digested platform-side.
     * @param  string|null  $binding  Optional binding that MUST serve this request (a comparison recompute).
     */
    public function __construct(
        protected string $id,
        protected string $measurement,
        protected array $params = [],
        protected ?string $binding = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/analyze";
    }

    protected function defaultQuery(): array
    {
        return ['async' => 'false'];
    }

    protected function defaultBody(): array
    {
        $body = [
            'measurement' => $this->measurement,
            'params' => $this->params,
        ];

        if ($this->binding !== null) {
            $body['binding'] = $this->binding;
        }

        return $body;
    }
}
