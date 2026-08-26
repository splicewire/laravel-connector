<?php

namespace Splicewire\Client\Requests\TenantBroker;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a brokered tenant
 *
 * Provision a child tenant on behalf of one of your own customers, authenticated with a
 * `tenant:provision` service token.
 *
 * The child is attributed to the token's own tenant and its slug is prefixed with yours, so you
 * supply only the local part. Provisioning is asynchronous: this returns `202`, and the terminal
 * status is delivered to `callback_url` if you supply one.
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
