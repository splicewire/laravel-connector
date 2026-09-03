<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Issue an intake link for an entity
 *
 * The entity-shaped issuer (beam-facade 121, T4). Mints the settled vocabulary: the
 * unsectioned SUBJECT link `entity:intake:{id}` for the party who owes the intake, and the
 * sectioned DELEGATE link `entity:intake:{id}:{section}` for someone brought in to fill one
 * part of it. One link kind, section as an optional narrowing — a prefix relation, not two
 * vocabularies.
 *
 * ⚠️ THE ISSUER IS SUBJECT-SHAPED, NOT SCOPE-SHAPED, AND THAT IS THE AUTHORIZATION DECISION.
 * The obvious reading of "a scope-agnostic issuer" is one mount taking a `scope` string in the
 * body. That endpoint mints authority from a value the CALLER names: the server would have to
 * re-derive the subject from the string in order to authorize it, and any scope kind it failed
 * to parse would either be refused (making it not scope-agnostic) or minted un-authorized. The
 * subject arrives in the URL, is resolved to a row, and is authorized as a row; the scope
 * string is then DERIVED. Adding a third subject kind is a new mount next to this one, which
 * is the cost of never letting a client name its own grant.
 *
 * ⚠️ `landing_url` IS STILL WRITTEN, AND IT IS NO LONGER THE ANSWER. The column is
 * `NOT NULL` in all 17 already-migrated tenant schemas — the package stub is nullable as of
 * beam-facade 121 B1, but a `create_*` stub reaches only a fresh database and the convergent
 * guard cannot alter an existing column's nullability, so the per-tenant `ALTER` is still
 * outstanding. A value is therefore supplied here so the mint does not die on the constraint.
 * It is the subject's intake ROOT, i.e. the honest fallback: the position an entity link
 * actually lands on is computed at resolve time by {@see GuestLinkPosition}, which overrides
 * this for every `entity:intake:` scope. Delete this line — do not "fix" it — once the tenant
 * schemas are converged.
 */
class CreateGuestToken extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $entity  The entity.
     * @param  string  $section  Must not be greater than 255 characters.
     * @param  string  $label  Must not be greater than 255 characters.
     * @param  string  $expiresAt  Must be a valid date. Must be a date after <code>now</code>.
     * @param  array<string, mixed>  $params
     */
    public function __construct(
        protected string $entity,
        protected ?string $section = null,
        protected ?string $label = null,
        protected ?string $expiresAt = null,
        protected array $params = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/intake/entities/{$this->entity}/guest-tokens";
    }

    protected function defaultBody(): array
    {
        return [
            'section' => $this->section,
            'label' => $this->label,
            'expires_at' => $this->expiresAt,
            'params' => $this->params,
        ];
    }
}
