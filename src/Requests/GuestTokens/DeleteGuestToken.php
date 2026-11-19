<?php

namespace Splicewire\Client\Requests\GuestTokens;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Revoke a guest link
 *
 * Revoke an intake link by its ID. The caller must be allowed to manage its subject.
 * An unknown or inaccessible link returns 404.
 */
class DeleteGuestToken extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string  $id  The UUID of the guest link.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/guest-tokens/{$this->id}";
    }
}
