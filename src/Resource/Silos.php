<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Silos\ListSilo;
use Splicewire\Client\Resource;

class Silos extends Resource
{
    public function listSilos(): Response
    {
        return $this->connector->send(new ListSilo);
    }
}
