<?php

namespace Splicewire\Client\Requests\Assessments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show Check
 *
 * A single check by id.
 */
class GetEntityAssessment extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The identifier of the entity assessment.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/entity-assessments/{$this->id}";
    }
}
