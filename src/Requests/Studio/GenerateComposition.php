<?php

namespace Splicewire\Client\Requests\Studio;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Run the Studio lifecycle from an Idea: promote it into a Composition shaped by its
 * active (or given) Brief, record the Idea->Composition lineage, and optionally publish.
 */
class GenerateComposition extends Request implements HasBody
{
	use HasJsonBody;

	protected Method $method = Method::POST;

	/**
	 * @param string $ideaId The Idea to promote.
	 * @param array{brief_id?: string, context_scope_id?: string, provider?: string, model?: string, pause?: bool, publish?: bool} $options
	 */
	public function __construct(
		protected string $ideaId,
		protected array $options = [],
	) {
	}

	public function resolveEndpoint(): string
	{
		return "/api/v1/studio/ideas/{$this->ideaId}/generate-composition";
	}

	protected function defaultBody(): array
	{
		return $this->options;
	}
}
