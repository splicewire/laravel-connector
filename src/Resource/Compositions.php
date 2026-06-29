<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Rushing\CompositionSpineData\Io\StructuredExport;
use Splicewire\Client\Data\Composition;
use Splicewire\Client\Data\ExportResult;
use Splicewire\Client\Requests\Compositions\ExportComposition;
use Splicewire\Client\Requests\Compositions\GetComposition;
use Splicewire\Client\Requests\Compositions\PublishComposition;
use Splicewire\Client\Resource;

class Compositions extends Resource
{
	public function getComposition(string $id): Response
	{
		return $this->connector->send(new GetComposition($id));
	}

	/**
	 * Typed view over the `{data: {...}}` envelope.
	 */
	public function get(string $id): Composition
	{
		return Composition::fromResponse($this->getComposition($id));
	}

	public function publishComposition(string $id, string $format = 'html'): Response
	{
		return $this->connector->send(new PublishComposition($id, $format));
	}

	/**
	 * Returns the RAW deliverable body (html|markdown|raw), not a JSON envelope.
	 */
	public function exportComposition(string $id, string $format = 'html'): Response
	{
		return $this->connector->send(new ExportComposition($id, $format));
	}

	/**
	 * Typed export — the raw deliverable body paired with its content type.
	 */
	public function export(string $id, string $format = 'html'): ExportResult
	{
		return ExportResult::fromResponse($this->exportComposition($id, $format));
	}

	/**
	 * Typed structured export (ADR-0041): the filled schema as JSON — the
	 * host-supplied generation schema echoed back alongside the generated
	 * `{type, fields, groundingTokens}` nodes the antenna renders itself.
	 */
	public function exportStructured(string $id): StructuredExport
	{
		$response = $this->exportComposition($id, 'structured');
		$decoded = json_decode($response->body(), true);

		return StructuredExport::fromArray(is_array($decoded) ? $decoded : []);
	}

	/*
	 * TODO(antenna read API): there is no page/site published-read endpoint on the
	 * Splicewire tenant API yet (no pages()/sites() resource). A BFF/relay layer +
	 * published-read client are blocked on splicewire-app shipping the page/site CMS
	 * read API. Do not add pages()/sites() here until that exists.
	 */
}
