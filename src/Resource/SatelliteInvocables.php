<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\SatelliteInvocables\ActivateSatelliteInvocable;
use Splicewire\Client\Requests\SatelliteInvocables\CreateSatelliteInvocable;
use Splicewire\Client\Requests\SatelliteInvocables\UnbindSatelliteInvocable;
use Splicewire\Client\Resource;

class SatelliteInvocables extends Resource
{
    public function createSatelliteInvocable(string $capability, string $endpoint, ?string $alias = null): Response
    {
        return $this->connector->send(new CreateSatelliteInvocable($capability, $endpoint, $alias));
    }

    public function bind(string $capability, string $endpoint, ?string $alias = null): array
    {
        $data = $this->createSatelliteInvocable($capability, $endpoint, $alias)->throw()->json('data');
        if (! is_string($data['conduitId'] ?? null) || $data['conduitId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the new binding with its one-time secret.');
        }
        if (! is_string($data['secret'] ?? null) || $data['secret'] === '') {
            throw new \UnexpectedValueException('The platform did not return the new binding with its one-time secret.');
        }

        return is_array($data) ? $data : [];
    }

    public function activateSatelliteInvocable(string $id): Response
    {
        return $this->connector->send(new ActivateSatelliteInvocable($id));
    }

    public function activate(string $id): array
    {
        $data = $this->activateSatelliteInvocable($id)->throw()->json('data');
        if (! is_string($data['conduitId'] ?? null) || $data['conduitId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the activated binding.');
        }
        if (! is_string($data['state'] ?? null) || $data['state'] === '') {
            throw new \UnexpectedValueException('The platform did not return the activated binding.');
        }

        return is_array($data) ? $data : [];
    }

    public function unbindSatelliteInvocable(string $id): Response
    {
        return $this->connector->send(new UnbindSatelliteInvocable($id));
    }

    public function unbind(string $id): array
    {
        $data = $this->unbindSatelliteInvocable($id)->throw()->json('data');
        if (! is_string($data['conduitId'] ?? null) || $data['conduitId'] === '') {
            throw new \UnexpectedValueException('The platform did not confirm the removed binding.');
        }

        return is_array($data) ? $data : [];
    }
}
