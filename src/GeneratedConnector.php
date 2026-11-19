<?php

namespace Splicewire\Client;

use Saloon\Http\Connector;
use Splicewire\Client\Resource\Assessments;
use Splicewire\Client\Resource\Auth;
use Splicewire\Client\Resource\Compositions;
use Splicewire\Client\Resource\ContextScopes;
use Splicewire\Client\Resource\Determination;
use Splicewire\Client\Resource\Embeddings;
use Splicewire\Client\Resource\EntityGovernanceRules;
use Splicewire\Client\Resource\Evidence;
use Splicewire\Client\Resource\Extensions;
use Splicewire\Client\Resource\Fragments;
use Splicewire\Client\Resource\Grounding;
use Splicewire\Client\Resource\GuestTokens;
use Splicewire\Client\Resource\Intake;
use Splicewire\Client\Resource\Media;
use Splicewire\Client\Resource\Models;
use Splicewire\Client\Resource\Obligations;
use Splicewire\Client\Resource\Registrations;
use Splicewire\Client\Resource\SatelliteInvocables;
use Splicewire\Client\Resource\Schemas;
use Splicewire\Client\Resource\SectionRevisions;
use Splicewire\Client\Resource\Studio;
use Splicewire\Client\Resource\Tags;
use Splicewire\Client\Resource\TenantBroker;
use Splicewire\Client\Resource\Thread;

class GeneratedConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return 'https://app.splicewire.test';
    }

    public function guestTokens(): GuestTokens
    {
        return new GuestTokens($this);
    }

    public function compositions(): Compositions
    {
        return new Compositions($this);
    }

    public function entityGovernanceRules(): EntityGovernanceRules
    {
        return new EntityGovernanceRules($this);
    }

    public function evidence(): Evidence
    {
        return new Evidence($this);
    }

    public function obligations(): Obligations
    {
        return new Obligations($this);
    }

    public function registrations(): Registrations
    {
        return new Registrations($this);
    }

    public function assessments(): Assessments
    {
        return new Assessments($this);
    }

    public function determination(): Determination
    {
        return new Determination($this);
    }

    public function auth(): Auth
    {
        return new Auth($this);
    }

    public function fragments(): Fragments
    {
        return new Fragments($this);
    }

    public function sectionRevisions(): SectionRevisions
    {
        return new SectionRevisions($this);
    }

    public function intake(): Intake
    {
        return new Intake($this);
    }

    public function satelliteInvocables(): SatelliteInvocables
    {
        return new SatelliteInvocables($this);
    }

    public function grounding(): Grounding
    {
        return new Grounding($this);
    }

    public function extensions(): Extensions
    {
        return new Extensions($this);
    }

    public function media(): Media
    {
        return new Media($this);
    }

    public function models(): Models
    {
        return new Models($this);
    }

    public function schemas(): Schemas
    {
        return new Schemas($this);
    }

    public function embeddings(): Embeddings
    {
        return new Embeddings($this);
    }

    public function studio(): Studio
    {
        return new Studio($this);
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

    public function thread(): Thread
    {
        return new Thread($this);
    }
}
