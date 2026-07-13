<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * updateThread
 */
class UpdateThread extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return "/api/v1/threads/{$this->id}";
    }

    /**
     * @param  string  $id  The ID of the thread.
     */
    public function __construct(
        protected string $id,
    ) {}
}
