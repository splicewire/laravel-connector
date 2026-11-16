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
 *
 * The answer carries the child's `satelliteToken` once; it is never shown again.
 */
class CreateTenant extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $slug  The local workspace slug: one lowercase DNS label (letters, numbers and hyphens, starting and ending with a letter or number, at most 56 characters; case is folded). Brokered requests are prefixed with the parent slug by the server, and the prefixed slug must fit the same rule.
     * @param  string  $name  The workspace display name; defaults to a name derived from the local slug.
     * @param  string  $ownerEmail  Email address of the user who will own the provisioned workspace. On a brokered request it must name an active member of the broker's own workspace.
     * @param  string  $planSlug  Slug of the commerce plan to attach to the workspace.
     * @param  string  $storage  Storage state to provision into: 'pooled' or 'schema'. Omit to let the plan (or the host default) decide; Isolated Database is never a creation-time choice.
     * @param  array<string, mixed>  $scaffoldPackSlugs  Slugs of existing scaffold packs to apply during provisioning.
     * @param  int  $commitmentMonths  Commitment length in months for a direct workspace subscription. Brokered children use their parent subscription instead.
     * @param  string  $callbackUrl  Webhook endpoint for the terminal status of brokered provisioning.
     * @param  string  $callbackToken  Bearer credential sent to the provisioning status webhook.
     * @param  string  $parentTenantId  Existing parent workspace ID selected by Root. Service-token callers use their token-bound broker instead and cannot supply this field.
     */
    public function __construct(
        protected string $slug,
        protected ?string $name = null,
        protected ?string $ownerEmail = null,
        protected ?string $planSlug = null,
        protected ?string $storage = null,
        protected ?array $scaffoldPackSlugs = null,
        protected ?int $commitmentMonths = null,
        protected ?string $callbackUrl = null,
        protected ?string $callbackToken = null,
        protected ?string $parentTenantId = null,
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
            'ownerEmail' => $this->ownerEmail,
            'planSlug' => $this->planSlug,
            'storage' => $this->storage,
            'scaffoldPackSlugs' => $this->scaffoldPackSlugs,
            'commitmentMonths' => $this->commitmentMonths,
            'callbackUrl' => $this->callbackUrl,
            'callbackToken' => $this->callbackToken,
            'parentTenantId' => $this->parentTenantId,
        ];
    }
}
