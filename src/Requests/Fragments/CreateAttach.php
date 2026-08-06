<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasMultipartBody;

/**
 * Attach a file as an Attachment Fragment (unindexed, no Silo) — the
 * guide-upload seam (music-render-wire): multipart field `file`, and the
 * response surfaces the attached media (`data.media.0.uuid`) so the upload can
 * be referenced from elsewhere, e.g. a music cell's melody_ref.
 */
class CreateAttach extends Request implements HasBody
{
    use HasMultipartBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $file  The file contents (string, resource, or StreamInterface).
     * @param  string  $fileName  The client file name (drives server-side type sniffing).
     */
    public function __construct(
        protected mixed $file,
        protected string $fileName,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/fragments/attach';
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue(name: 'file', value: $this->file, filename: $this->fileName),
        ];
    }
}
