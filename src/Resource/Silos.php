<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Silos\ListSilo;
use Splicewire\Client\Resource;

class Silos extends Resource
{
    public function listSilo(
        ?string $sort = null,
        ?string $include = null,
        ?int $page = null,
        ?int $perPage = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListSilo($sort, $include, $page, $perPage, $filter));
    }
}
