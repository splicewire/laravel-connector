<?php

namespace Splicewire\Client\Requests\TenantBroker;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Provision a Brokered Tenant for one of the broker's own customers (ADR-0043),
 * authenticated by the satellite's `tenant:provision` service token. The server
 * attributes the child to the token's home tenant and composes the parent-prefixed
 * slug; the caller supplies the child's local `slug` plus optional owner/plan/
 * starter-pack/callback fields. Provisioning is async — returns 202.
 */
class CreateTenant extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $slug  The child's local slug (parent-prefixed server-side; max 56).
     * @param  string  $name  The child tenant's display name.
     * @param  string  $ownerEmail  The child's owner email.
     * @param  string  $planSlug  A plan to attach to the child.
     * @param  array<string, mixed>  $scaffoldPackSlugs  Starter packs to apply on provision.
     * @param  int  $commitmentMonths  Optional commitment length (min 1).
     * @param  string  $callbackUrl  A webhook URL for the terminal provisioning status.
     * @param  string  $callbackToken  A bearer token echoed on the status webhook.
     */
    public function __construct(
        protected string $slug,
        protected ?string $name = null,
        protected ?string $ownerEmail = null,
        protected ?string $planSlug = null,
        protected array $scaffoldPackSlugs = [],
        protected ?int $commitmentMonths = null,
        protected ?string $callbackUrl = null,
        protected ?string $callbackToken = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/broker/tenants';
    }

    protected function defaultBody(): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'owner_email' => $this->ownerEmail,
            'plan_slug' => $this->planSlug,
            'scaffold_pack_slugs' => $this->scaffoldPackSlugs,
            'commitment_months' => $this->commitmentMonths,
            'callback_url' => $this->callbackUrl,
            'callback_token' => $this->callbackToken,
        ];
    }
}
