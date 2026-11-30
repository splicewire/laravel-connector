<?php

namespace Splicewire\Client\Requests\Determination;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Revise a business's facts and check it again
 *
 * Appends a facts revision for an existing declaration and re-checks it over the same scope as a re-check. A new answer is recorded only when it changed.
 */
class ReviseDeclaration extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the declaration.
     * @param  array<string, mixed>  $declaration  The business's revised facts — the whole set, in the shape the compliance check reads.
     */
    public function __construct(
        protected string $id,
        protected array $declaration,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/declarations/{$this->id}/revise";
    }

    protected function defaultBody(): array
    {
        return [
            'declaration' => $this->declaration,
        ];
    }
}
