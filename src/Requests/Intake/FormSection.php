<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Read only the section schemas and answers this actor may submit.
 */
class FormSection extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $entity  The entity.
     * @param  string  $section  The section.
     */
    public function __construct(
        protected string $entity,
        protected string $section,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/intake/entities/{$this->entity}/sections/{$this->section}/form";
    }
}
