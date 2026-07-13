<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Media\GetAmediaItemsContents;
use Splicewire\Client\Resource;

class Media extends Resource
{
    /**
     * @param  string  $id  The ID of the medium.
     */
    public function getAmediaItemsContents(string $id): Response
    {
        return $this->connector->send(new GetAmediaItemsContents($id));
    }
}
