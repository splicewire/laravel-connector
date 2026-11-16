<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\GuestTokens\DeleteGuestToken;
use Splicewire\Client\Requests\GuestTokens\GetT;
use Splicewire\Client\Resource;

class GuestTokens extends Resource
{
    public function resolveResponse(string $token): Response
    {
        return $this->connector->send(new GetT($token));
    }

    public function resolve(string $token): array
    {
        $data = $this->resolveResponse($token)->throw()->json();

        return is_array($data) ? $data : [];
    }

    public function revokeResponse(string $guestTokenId): Response
    {
        return $this->connector->send(new DeleteGuestToken($guestTokenId));
    }

    public function revoke(string $guestTokenId): array
    {
        $data = $this->revokeResponse($guestTokenId)->throw()->json();

        return is_array($data) ? $data : [];
    }
}
