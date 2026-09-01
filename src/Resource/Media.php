<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Media\DownloadMedium;
use Splicewire\Client\Resource;

class Media extends Resource
{
    public function downloadMedium(string $id): Response
    {
        return $this->connector->send(new DownloadMedium($id));
    }
}
