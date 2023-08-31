<?php

namespace SpearGen\Client\Requests\Fragments;

use DateTime;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * importFragmentsFromSpreadsheetExcelCSV
 */
class ImportFragmentsFromSpreadsheetExcelCsv extends Request implements HasBody
{
	use HasJsonBody;

	protected Method $method = Method::POST;


	public function resolveEndpoint(): string
	{
		return "/api/v1/fragments/upload";
	}


	public function __construct()
	{
	}
}
