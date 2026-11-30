<?php

namespace Splicewire\Client\Requests\Determination;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Check Declaration
 *
 * Write operation `check` on the `declarations` resource.
 */
class CreateCheck extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $name  The business's name, as it should appear in your declarations.
     * @param  array<string, mixed>  $declaration  The facts the business declares, in the shape the compliance check reads.
     */
    public function __construct(
        protected string $name,
        protected array $declaration,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/declarations/check';
    }

    protected function defaultBody(): array
    {
        return [
            'name' => $this->name,
            'declaration' => $this->declaration,
        ];
    }
}
