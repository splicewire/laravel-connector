<?php

namespace Splicewire\Client\Requests\Models;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show the model configuration
 *
 * The whole Models surface in one read: the model catalog per modality (the platform floor plus
 * anything this tenant has added), the role pins, and the configured providers. Everything the
 * Providers → Catalog → Roles → Routing screens render comes from this one call.
 */
class ListModel extends Request
{
    protected Method $method = Method::GET;

    public function __construct() {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/system/models';
    }
}
