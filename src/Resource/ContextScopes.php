<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\ContextScopes\CreateContextScope;
use Splicewire\Client\Requests\ContextScopes\GetContextScope;
use Splicewire\Client\Requests\ContextScopes\ListContextScopes;
use Splicewire\Client\Resource;

/**
 * ContextScopes — the scope-authoring path a satellite uses to compose a reusable corpus subset
 * it then grounds generations from by id (via `context_scope_id` on generateComposition, or the
 * satellite pipeline's `contextScopeRef()`). Fragments themselves are authored via
 * {@see Fragments}; a scope names/queries them.
 */
class ContextScopes extends Resource
{
    public function listContextScopes(): Response
    {
        return $this->connector->send(new ListContextScopes);
    }

    public function getContextScope(string $id): Response
    {
        return $this->connector->send(new GetContextScope($id));
    }

    /**
     * @param  array{name?: string, silos?: array<int, mixed>, tags?: array<int, mixed>, input?: string, fragments?: array<int, mixed>}  $attributes
     */
    public function createContextScope(array $attributes = []): Response
    {
        return $this->connector->send(new CreateContextScope($attributes));
    }
}
