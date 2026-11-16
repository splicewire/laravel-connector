<?php

namespace Splicewire\Client\Requests\EntityGovernanceRules;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Entity Governance Rules
 *
 * Paginated list of entity governance rules.
 */
class ListEntityGovernanceRule extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  int  $page  Page number for resources that use offset pagination.
     * @param  int  $perPage  Records per page. Defaults to 20.
     * @param  string  $filterVariant  A declared filter variant of this resource, used for schema, execution and saved views.
     * @param  string  $cursor  Opaque continuation cursor returned by the previous page.
     */
    public function __construct(
        protected ?int $page = null,
        protected ?int $perPage = null,
        protected ?string $filterVariant = null,
        protected ?string $cursor = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/entity-governance-rules';
    }

    protected function defaultQuery(): array
    {
        $query = [
            'page' => $this->page,
            'perPage' => $this->perPage,
            'filterVariant' => $this->filterVariant,
            'cursor' => $this->cursor,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
