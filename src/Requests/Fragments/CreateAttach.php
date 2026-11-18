<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasMultipartBody;

/**
 * Attach a file
 *
 * Store a file (PDF, image, or MIDI) as an **Attachment Fragment** — unindexed, in no Silo, with no
 * text extraction. A model can read its raw bytes natively within a single request; it does not enter
 * the searchable corpus. The response surfaces the attached media record, so its uuid can be
 * referenced from elsewhere (a music cell's `melody_ref`, for instance).
 *
 * This mints a NEW Fragment from a loose file. To attach media to a Fragment that already exists,
 * use the relative route `POST /fragments/{fragment}/media` instead. To extract a file into the
 * searchable corpus, use `POST /fragments/ingest` — that is a different intent, not a flag on this one.
 */
class CreateAttach extends Request implements HasBody
{
    use HasMultipartBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $file  The file contents (string, resource, or StreamInterface).
     * @param  string  $fileName  The client file name (drives server-side type sniffing).
     * @param  array<string, mixed>  $tags
     */
    public function __construct(
        protected mixed $file,
        protected string $fileName,
        protected array $tags = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/fragments/attach';
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue(name: 'file', value: $this->file, filename: $this->fileName),
            ...array_map(fn ($value) => new MultipartValue(name: 'tags', value: $value), $this->tags),
        ];
    }
}
