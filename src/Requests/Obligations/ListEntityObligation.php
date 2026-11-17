<?php

namespace Splicewire\Client\Requests\Obligations;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Obligations
 *
 * Paginated list of obligations. Supports the resource's declared filter and sort facets.
 */
class ListEntityObligation extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $sort  Sort the result set by one of `dueDate`. Prefix with `-` for descending (e.g. `-dueDate`). Comma-separate to sort by several.
     * @param  int  $page  Page number for resources that use offset pagination.
     * @param  int  $perPage  Records per page. Defaults to 20.
     * @param  string  $filterVariant  A declared filter variant of this resource, used for schema, execution and saved views.
     * @param  string  $cursor  Opaque continuation cursor returned by the previous page.
     * @param  array<string, mixed>  $filter  Keyed by facet: entityId, filingBody, jurisdiction, status.
     */
    public function __construct(
        protected ?string $sort = null,
        protected ?int $page = null,
        protected ?int $perPage = null,
        protected ?string $filterVariant = null,
        protected ?string $cursor = null,
        protected array $filter = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/entity-obligations';
    }

    protected function defaultQuery(): array
    {
        $query = [
            'sort' => $this->sort,
            'page' => $this->page,
            'perPage' => $this->perPage,
            'filterVariant' => $this->filterVariant,
            'cursor' => $this->cursor,
        ];

        foreach ($this->filter as $facet => $value) {
            $query["filter[{$facet}]"] = $value;
        }

        return array_filter($query, fn ($value) => $value !== null);
    }
}
