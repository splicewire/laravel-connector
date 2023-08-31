<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Fragments\GetFragment;
use SpearGen\Client\Requests\Fragments\ImportFragmentsFromSpreadsheetExcelCsv;
use SpearGen\Client\Requests\Fragments\ListFragmentsReferToeloquentFilterDocumentationhttpsgithubcommehdiFathieloquentFilterForFilteringParameters;
use SpearGen\Client\Requests\Fragments\UpsertFragment;
use SpearGen\Client\Resource;

class Fragments extends Resource
{
	/**
	 * @param string $id The ID of the fragment.
	 */
	public function getFragment(string $id): Response
	{
		return $this->connector->send(new GetFragment($id));
	}


	/**
	 * @param string $id The ID of the fragment.
	 */
	public function upsertFragment(string $id): Response
	{
		return $this->connector->send(new UpsertFragment($id));
	}


	public function importFragmentsFromSpreadsheetExcelCsv(): Response
	{
		return $this->connector->send(new ImportFragmentsFromSpreadsheetExcelCsv());
	}


	public function listFragmentsReferToeloquentFilterDocumentationhttpsgithubcommehdiFathieloquentFilterForFilteringParameters(
	): Response
	{
		return $this->connector->send(new ListFragmentsReferToeloquentFilterDocumentationhttpsgithubcommehdiFathieloquentFilterForFilteringParameters());
	}


	/**
	 * @todo Fix duplicated method name
	 */
	public function upsertFragmentDuplicate1(): Response
	{
		return $this->connector->send(new UpsertFragment());
	}
}
