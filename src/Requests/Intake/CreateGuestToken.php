<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Issue an intake link for an entity
 *
 * Issue a link for an entity intake, optionally restricted to one section. The caller must
 * be allowed to manage the entity. The response includes the issued link.
 */
class CreateGuestToken extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $entity  The entity.
     * @param  string  $section  Section key within the entity intake definition; omission grants access to the subject intake rather than one section.
     * @param  string  $label  Display label used to identify this issued link in management views.
     * @param  string  $expiresAt  Future instant after which the link can no longer be used; omission leaves it without an expiry.
     * @param  array<string, mixed>  $params  Additional parameters stored with the issued link; these do not determine its scope or role.
     */
    public function __construct(
        protected string $entity,
        protected ?string $section = null,
        protected ?string $label = null,
        protected ?string $expiresAt = null,
        protected ?array $params = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/intake/entities/{$this->entity}/guest-tokens";
    }

    protected function defaultBody(): array
    {
        return [
            'section' => $this->section,
            'label' => $this->label,
            'expiresAt' => $this->expiresAt,
            'params' => $this->params,
        ];
    }
}
