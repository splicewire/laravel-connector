<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Studio\CreateBrief;
use Splicewire\Client\Requests\Studio\CreateIdea;
use Splicewire\Client\Requests\Studio\GenerateComposition;
use Splicewire\Client\Resource;

class Studio extends Resource
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function createIdea(string $profile, array $payload = []): Response
    {
        return $this->connector->send(new CreateIdea($profile, $payload));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function createBrief(string $ideaId, array $payload = []): Response
    {
        return $this->connector->send(new CreateBrief($ideaId, $payload));
    }

    /**
     * `grounding` is the ONE grounding input (ADR-0076): an ordered typed source list
     * (`context_scope` id-or-selector, `webhook`, `facts`) that JOINS the schema-declared set by
     * default — later sources refine earlier ones (token collisions resolve last-write-wins) — or
     * `{replace: true, sources: [...]}` to substitute it. The retired `context_scope_id` /
     * `grounding_ref` keys are still accepted for one deprecation cycle and shim into the list.
     *
     * @param  array{brief_id?: string, grounding?: array<int|string, mixed>, provider?: string, model?: string, pause?: bool, publish?: bool}  $options
     */
    public function generateComposition(string $ideaId, array $options = []): Response
    {
        return $this->connector->send(new GenerateComposition($ideaId, $options));
    }
}
