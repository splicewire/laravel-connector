<?php

namespace Splicewire\Client\Requests\ContextScopes;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a ContextScope — a named, reusable corpus subset a generation can ground from by id
 * (`context_scope_id`). Compose it by an explicit `fragments` list and/or by `silos`/`tags`
 * boolean boundary, optionally with a seed `input` query; the platform resolves the scope's
 * Fragments into the grounding snapshot at generate time.
 */
class CreateContextScope extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array{name?: string, silos?: array<int, mixed>, tags?: array<int, mixed>, input?: string, fragments?: array<int, mixed>}  $attributes
     */
    public function __construct(
        protected array $attributes = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/context-scopes';
    }

    protected function defaultBody(): array
    {
        return $this->attributes;
    }
}
