<?php

namespace Splicewire\Client\Requests\Determination;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Resources
 */
class GetResource extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $resource  The registered resource key.
     * @param  string  $filterVariant  A declared filter variant of this resource, used for schema, execution and saved views.
     * @param  int  $page  Page number for resources that use offset pagination.
     * @param  int  $perPage  Maximum number of rows to return per page.
     * @param  string  $cursor  Opaque continuation cursor returned by the previous page.
     */
    public function __construct(
        protected string $resource,
        protected ?string $filterVariant = null,
        protected ?int $page = null,
        protected ?int $perPage = null,
        protected ?string $cursor = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/stud/frame/resources/{$this->resource}";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'filterVariant' => $this->filterVariant,
            'page' => $this->page,
            'per_page' => $this->perPage,
            'cursor' => $this->cursor,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
