<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update Section
 *
 * Submit (or re-submit to update) ONE section of an entity's intake. Accepts either an
 * authenticated tenant user or a guest token scoped to exactly this entity+section — a
 * section-scoped guest can only touch its own section (a mismatch is 403), and a re-submission
 * supersedes as the section's current answer while the prior stays on the timeline.
 */
class UpdateSection extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $entity  The entity.
     * @param  string  $section  The section.
     * @param  array<string, mixed>  $fields  The section's answer fields.
     */
    public function __construct(
        protected string $entity,
        protected string $section,
        protected array $fields = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/intake/entities/{$this->entity}/sections/{$this->section}";
    }

    protected function defaultBody(): array
    {
        return [
            'fields' => $this->fields,
        ];
    }
}
