<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Tags\ListTag;
use Splicewire\Client\Resource;

class Tags extends Resource
{
    public function listTag(
        ?string $sort = null,
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListTag($sort, $page, $perPage, $filterVariant, $cursor, $filter));
    }
}
