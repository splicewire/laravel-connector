<?php

namespace Splicewire\Client;

use Saloon\Http\Connector;
use Splicewire\Client\Resource\Auth;
use Splicewire\Client\Resource\Compositions;
use Splicewire\Client\Resource\ContextScopes;
use Splicewire\Client\Resource\Embeddings;
use Splicewire\Client\Resource\Extensions;
use Splicewire\Client\Resource\Fragments;
use Splicewire\Client\Resource\Grounding;
use Splicewire\Client\Resource\Intake;
use Splicewire\Client\Resource\Media;
use Splicewire\Client\Resource\Models;
use Splicewire\Client\Resource\Schemas;
use Splicewire\Client\Resource\Silos;
use Splicewire\Client\Resource\Studio;
use Splicewire\Client\Resource\Tags;
use Splicewire\Client\Resource\TenantBroker;
use Splicewire\Client\Resource\Thread;

/**
 * splicewire
 */
class GeneratedConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return 'https://app.splicewire.test';
    }

    public function auth(): Auth
    {
        return new Auth($this);
    }

    public function thread(): Thread
    {
        return new Thread($this);
    }

    public function studio(): Studio
    {
        return new Studio($this);
    }

    public function compositions(): Compositions
    {
        return new Compositions($this);
    }

    public function schemas(): Schemas
    {
        return new Schemas($this);
    }

    public function embeddings(): Embeddings
    {
        return new Embeddings($this);
    }

    public function fragments(): Fragments
    {
        return new Fragments($this);
    }

    public function media(): Media
    {
        return new Media($this);
    }

    public function models(): Models
    {
        return new Models($this);
    }

    public function silos(): Silos
    {
        return new Silos($this);
    }

    public function contextScopes(): ContextScopes
    {
        return new ContextScopes($this);
    }

    public function tags(): Tags
    {
        return new Tags($this);
    }

    public function tenants(): TenantBroker
    {
        return new TenantBroker($this);
    }

    public function intake(): Intake
    {
        return new Intake($this);
    }

    public function grounding(): Grounding
    {
        return new Grounding($this);
    }

    /**
     * Hand residue, mirroring `auth()` above — see `Resource\Extensions`' own docblock
     * (spec-excluded domain, ticket 09).
     */
    public function extensions(): Extensions
    {
        return new Extensions($this);
    }
}
