<?php

namespace SpearGen\Client;

use Saloon\Http\Connector;
use SpearGen\Client\Resource\Auth;
use SpearGen\Client\Resource\Chat;
use SpearGen\Client\Resource\Embeddings;
use SpearGen\Client\Resource\Endpoints;
use SpearGen\Client\Resource\Fragment;
use SpearGen\Client\Resource\Fragments;
use SpearGen\Client\Resource\Models;
use SpearGen\Client\Resource\Notion;
use SpearGen\Client\Resource\Silos;
use SpearGen\Client\Resource\Tags;

/**
 * SpearGen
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


	public function endpoints(): Endpoints
	{
		return new Endpoints($this);
	}


	public function fragment(): Fragment
	{
		return new Fragment($this);
	}


	public function fragments(): Fragments
	{
		return new Fragments($this);
	}


	public function models(): Models
	{
		return new Models($this);
	}


	public function notion(): Notion
	{
		return new Notion($this);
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
