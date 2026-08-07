<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Media\ListDownload;
use Splicewire\Client\Resource;

class Media extends Resource
{
    public function listDownload(string $id): Response
    {
        return $this->connector->send(new ListDownload($id));
    }
}
