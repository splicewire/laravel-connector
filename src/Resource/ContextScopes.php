<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\ContextScopes\CreateContextScope;
use Splicewire\Client\Requests\ContextScopes\GetContextScope;
use Splicewire\Client\Requests\ContextScopes\ListContextScope;
use Splicewire\Client\Resource;

class ContextScopes extends Resource
{
    public function listContextScope(
        ?string $sort = null,
        ?string $include = null,
        ?int $page = null,
        ?int $perPage = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListContextScope($sort, $include, $page, $perPage, $filter));
    }

    public function createContextScope(array $attributes = []): Response
    {
        return $this->connector->send(new CreateContextScope($attributes));
    }

    public function getContextScope(string $id): Response
    {
        return $this->connector->send(new GetContextScope($id));
    }
}
