<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasMultipartBody;

/**
 * Ingest a file
 *
 * Extract a file to text and store it as searchable Fragments. Accepts a **PDF** or a
 * **spreadsheet** (CSV, TSV, XLS, XLSX, ODS) on the same endpoint — the format is read off the file,
 * not off the path.
 *
 * Every Fragment is stamped with a citation anchor pointing back at where it came from — the page
 * number, or the section for a sectioned source — so generated content can cite it precisely.
 *
 * The two formats differ in arity and timing, and the response says which you got:
 *
 * - a **PDF** is one document and is ingested synchronously — `data` is the Fragment it produced;
 * - a **spreadsheet** is many rows and is queued — `data` is an **Ingest Run**, whose progress you
 *   poll at `GET /ingest-runs/{id}`. The response status is `202 Accepted`.
 *
 * To store a file WITHOUT extracting it into the searchable corpus, use `POST /fragments/attach`
 * instead — that is a different intent, not a flag on this one.
 */
class CreateIngest extends Request implements HasBody
{
    use HasMultipartBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $file  The file contents (string, resource, or StreamInterface).
     * @param  string  $fileName  The client file name (drives server-side type sniffing).
     * @param  array<string, mixed>  $tags
     * @param  array<string, mixed>  $silos
     * @param  string  $sourceType  Source classification used to choose extraction anchors and label imported content.
     * @param  int  $autoChunkSize  Requested automatic chunk size for imported content; zero leaves automatic sizing disabled.
     */
    public function __construct(
        protected mixed $file,
        protected string $fileName,
        protected array $tags = [],
        protected array $silos = [],
        protected ?string $source = null,
        protected ?string $sourceType = null,
        protected ?int $autoChunkSize = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/fragments/ingest';
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue(name: 'file', value: $this->file, filename: $this->fileName),
            ...array_map(fn ($value) => new MultipartValue(name: 'tags', value: $value), $this->tags),
            ...array_map(fn ($value) => new MultipartValue(name: 'silos', value: $value), $this->silos),
            ...($this->source === null ? [] : [new MultipartValue(name: 'source', value: $this->source)]),
            ...($this->sourceType === null ? [] : [new MultipartValue(name: 'sourceType', value: $this->sourceType)]),
            ...($this->autoChunkSize === null ? [] : [new MultipartValue(name: 'autoChunkSize', value: $this->autoChunkSize)]),
        ];
    }
}
