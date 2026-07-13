<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * uploadSpreadsheet
 *
 * Import Fragments from Spreadsheet (Excel, CSV)
 */
class UploadSpreadsheet extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/api/v1/file-fragments/upload';
    }

    public function __construct() {}
}
