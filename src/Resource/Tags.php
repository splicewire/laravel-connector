<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Tags\ListTag;
use Splicewire\Client\Resource;

class Tags extends Resource
{
    public function listTags(): Response
    {
        return $this->connector->send(new ListTag);
    }
}
