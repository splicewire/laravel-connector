<?php

namespace Splicewire\Client\Requests\Auth;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Device Code
 */
class CreateCode extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $label  A human label for the device or site being paired, used to name the token this grant eventually mints (`connector:<label>`). Omit for the `paired-site` default. Surrounding whitespace is trimmed; a blank label counts as omitted.
     */
    public function __construct(
        protected ?string $label = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/device/code';
    }

    protected function defaultBody(): array
    {
        return [
            'label' => $this->label,
        ];
    }
}
