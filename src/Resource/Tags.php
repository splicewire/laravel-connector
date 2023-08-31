<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Tags\ListTagsGetAlistOfFilteredTags;
use SpearGen\Client\Resource;

class Tags extends Resource
{
	public function listTagsGetAlistOfFilteredTags(): Response
	{
		return $this->connector->send(new ListTagsGetAlistOfFilteredTags());
	}
}
