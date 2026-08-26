<?php

namespace Splicewire\Client\Requests\ContextScopes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Context Scopes
 */
class ListContextScope extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $sort  Sort the result set by one of `createdAt`. Prefix with `-` for descending (e.g. `-createdAt`). Comma-separate to sort by several.
     * @param  string  $include  Comma-separated related resources to load alongside each record. One or more of `silos`, `tags`.
     * @param  int  $page  The page of results to return.
     * @param  int  $perPage  Records per page. Defaults to 20.
     * @param  array<string, mixed>  $filter  Keyed by facet: id, name, silos, tags.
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
        return '/api/v1/context-scopes';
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
