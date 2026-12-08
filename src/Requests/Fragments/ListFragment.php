<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Fragments
 *
 * Refer to [query builder documentation](https://spatie.be/docs/laravel-query-builder/v5/features/filtering) for filtering and sorting parameters.
 */
class ListFragment extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $sort  Sort the result set by one of `name`, `createdAt`, `updatedAt`. Prefix with `-` for descending (e.g. `-name`). Comma-separate to sort by several.
     * @param  string  $include  Comma-separated related resources to load alongside each record. One or more of `silos`, `tags`, `media`, `prompts`, `embeddings`, `lineage`.
     * @param  int  $page  The page of results to return.
     * @param  int  $perPage  Records per page. Defaults to 20.
     * @param  array<string, mixed>  $filter  Keyed by facet: concept, contentType, externalRef, holdsFile, keywords, media, name, producedByCircuit, silos, source, tags, tags:all.
     */
    public function __construct(
        protected ?string $sort = null,
        protected ?string $include = null,
        protected ?int $page = null,
        protected ?int $perPage = null,
        protected array $filter = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/fragments';
    }

    protected function defaultQuery(): array
    {
        $query = [
            'sort' => $this->sort,
            'include' => $this->include,
            'page' => $this->page,
            'perPage' => $this->perPage,
        ];

        foreach ($this->filter as $facet => $value) {
            $query["filter[{$facet}]"] = $value;
        }

        return array_filter($query, fn ($value) => $value !== null);
    }
}
