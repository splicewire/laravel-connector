<?php

namespace Splicewire\Client;

use Saloon\Http\Connector;
use Splicewire\Client\Resource\Auth;
use Splicewire\Client\Resource\Chat;
use Splicewire\Client\Resource\Embeddings;
use Splicewire\Client\Resource\Fragments;
use Splicewire\Client\Resource\Models;
use Splicewire\Client\Resource\Silos;
use Splicewire\Client\Resource\Tags;

/**
 * Splicewire
 */
class GeneratedConnector extends Connector
{
	public function resolveBaseUrl(): string
	{
		return 'http://gen.localhost.com';
	}


	public function auth(): Auth
	{
		return new Auth($this);
	}


	public function chat(): Chat
	{
		return new Chat($this);
	}


	public function embeddings(): Embeddings
	{
		return new Embeddings($this);
	}


	public function fragments(): Fragments
	{
		return new Fragments($this);
	}


	public function models(): Models
	{
		return new Models($this);
	}


	public function silos(): Silos
	{
		return new Silos($this);
	}


	public function tags(): Tags
	{
		return new Tags($this);
	}
}
