<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Studio\CreateBrief;
use Splicewire\Client\Requests\Studio\CreateIdea;
use Splicewire\Client\Requests\Studio\GenerateComposition;
use Splicewire\Client\Resource;

class Studio extends Resource
{
    public function createIdea(?string $profile = null, ?array $payload = null): Response
    {
        return $this->connector->send(new CreateIdea($profile, $payload));
    }

    public function generateComposition(string $ideaId, array $options = []): Response
    {
        return $this->connector->send(new GenerateComposition($ideaId, $options));
    }

    public function createBrief(?string $ideaId = null, ?array $payload = null): Response
    {
        return $this->connector->send(new CreateBrief($ideaId, $payload));
    }
}
