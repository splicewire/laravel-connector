<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Models\ListModel;
use Splicewire\Client\Resource;

class Models extends Resource
{
    public function listModel(): Response
    {
        return $this->connector->send(new ListModel);
    }
}
