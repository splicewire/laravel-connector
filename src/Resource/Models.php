<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Models\ListModels;
use Splicewire\Client\Resource;

class Models extends Resource
{
    public function listModels(): Response
    {
        return $this->connector->send(new ListModels);
    }
}
