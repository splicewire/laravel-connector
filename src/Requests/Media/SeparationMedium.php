<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Read a media file's separation run
 *
 * Answers the exact separation run for stem_set (default two_stem), params (the POST body's, JSON-encoded) and binding on this media: none, pending, completed with the stems (each a media uuid to download, with peak_dbfs, rms_dbfs, relative_db and silent), or failed with the named error. A pending run whose lock expired reads failed (stale); a new POST retries. Never starts a run.
 */
class SeparationMedium extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the media.
     * @param  string  $stemSet  two_stem (the default) or six_stem — the stem set the POST asked for.
     * @param  string  $params  The POST body's params object, JSON-encoded (e.g. {"segment":8,"denoise":true}). JSON because the run key digests typed values and a query string carries only strings. Absent means {}.
     * @param  string  $binding  The binding name the POST pinned, if any; absent means the default binding.
     */
    public function __construct(
        protected string $id,
        protected ?string $stemSet = 'two_stem',
        protected ?string $params = null,
        protected ?string $binding = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/separation";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'stem_set' => $this->stemSet,
            'params' => $this->params,
            'binding' => $this->binding,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
