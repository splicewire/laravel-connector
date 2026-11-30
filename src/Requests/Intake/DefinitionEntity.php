<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Redefine Entity
 *
 * Re-point an existing entity at another registered intake definition (entreport entity-management-build 11,
 * PL-10): when a foreign registration is added after provision, the satellite's composed definition for the entity
 * changes, and the entity's single `definition_ref` must follow it (OQ2). The next form and completeness reads use
 * the new definition's section set.
 *
 * Nothing is deleted. Section submissions are the entity's timeline, keyed by entity and section and never by
 * definition, so every answer stays on it; a section the new definition does not name simply stops being asked for
 * and counted, and comes back with its answer if a later re-point names it again. The new ref must be registered
 * (422 otherwise). The caller needs `update` on the entity; a guest link cannot re-point (the route sits in the
 * authenticated intake group). An entity with no lifecycle template gets the one its new definition selects; an
 * attached template is never replaced. A re-point to another ref re-runs the entity's lifecycle assessment, recorded
 * with trigger origin `repointed` (entity-management-build 36); a re-point to the ref it already has runs nothing.
 */
class DefinitionEntity extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $entity  The entity.
     * @param  string  $definitionRef  The registered intake definition ref the entity is re-pointed to. Example: https://acme.app.splicewire.com/schemas/entity-management/llc-tn-foreign-tx
     */
    public function __construct(
        protected string $entity,
        protected ?string $definitionRef = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/intake/entities/{$this->entity}/definition";
    }

    protected function defaultBody(): array
    {
        return [
            'definitionRef' => $this->definitionRef,
        ];
    }
}
