<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasMultipartBody;

/**
 * Attach File
 *
 * Upload a file (PDF or image) as an Attachment Fragment (unindexed, no Silo).
 * Pass `also_ingest=true` to promote to the ingest preset instead.
 */
class CreateAttach extends Request implements HasBody
{
    use HasMultipartBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $file  The file contents (string, resource, or StreamInterface).
     * @param  string  $fileName  The client file name (drives server-side type sniffing).
     * @param  array<string, mixed>  $tags
     * @param  array<string, mixed>  $siloIds
     */
    public function __construct(
        protected mixed $file,
        protected string $fileName,
        protected array $tags = [],
        protected ?bool $alsoIngest = null,
        protected array $siloIds = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/fragments/attach';
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue(name: 'file', value: $this->file, filename: $this->fileName),
            ...array_map(fn ($value) => new MultipartValue(name: 'tags', value: $value), $this->tags),
            ...($this->alsoIngest === null ? [] : [new MultipartValue(name: 'alsoIngest', value: $this->alsoIngest ? '1' : '0')]),
            ...array_map(fn ($value) => new MultipartValue(name: 'siloIds', value: $value), $this->siloIds),
        ];
    }
}
