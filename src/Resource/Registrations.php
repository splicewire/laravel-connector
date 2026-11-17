<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Registrations\GetEntityRegistration;
use Splicewire\Client\Requests\Registrations\ListEntityRegistration;
use Splicewire\Client\Resource;

class Registrations extends Resource
{
    public function listResponse(
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListEntityRegistration($page, $perPage, $filterVariant, $cursor, $filter));
    }

    public function list(
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): array {
        $data = $this->listResponse($page, $perPage, $filterVariant, $cursor, $filter)->throw()->json('data');

        return is_array($data) ? $data : [];
    }

    public function showResponse(string $registrationId): Response
    {
        return $this->connector->send(new GetEntityRegistration($registrationId));
    }

    public function show(string $registrationId): array
    {
        $data = $this->showResponse($registrationId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the registration.');
        }
        if (! is_string($data['standing'] ?? null) || $data['standing'] === '') {
            throw new \UnexpectedValueException('The platform did not return the registration.');
        }

        return is_array($data) ? $data : [];
    }
}
