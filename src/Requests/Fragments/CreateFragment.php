<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Fragment
 */
class CreateFragment extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  Fragment ID to update. Omit to create a new fragment.
     * @param  string  $externalRef  Satellite-owned external reference (namespaced, e.g. `numero:archetype:7`), unique within your tenant. Stamp seeded assets with it, then get-or-create by filtering on it — see the cross-site seeding convention.
     * @param  string  $contentType  IANA media type of `text`: `text/plain` (default), `text/markdown`, `text/html` or `application/json`.
     * @param  array<string, mixed>  $meta
     * @param  int  $autoChunkSize  When set, the text is auto-chunked into pieces of roughly this many characters.
     * @param  bool  $generateEmbeddings  Generate vector embeddings for this fragment so it is retrievable by semantic search.
     * @param  bool  $extractGraphEntities  Extract knowledge-graph entities and relationships from the text.
     * @param  array<string, mixed>  $tags  Tags to attach, by name or id.
     * @param  array<string, mixed>  $silos  Silos to file this fragment under, by name or id.
     */
    public function __construct(
        protected ?string $id = null,
        protected ?string $name = null,
        protected ?string $slug = null,
        protected ?string $externalRef = null,
        protected ?string $text = null,
        protected ?string $contentType = null,
        protected ?string $parentId = null,
        protected ?int $order = null,
        protected ?array $meta = null,
        protected ?int $autoChunkSize = null,
        protected ?bool $generateEmbeddings = null,
        protected ?bool $extractGraphEntities = null,
        protected ?string $userId = null,
        protected ?array $tags = null,
        protected ?array $silos = null,
        protected ?string $model = null,
        protected ?string $user = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/fragments';
    }

    protected function defaultBody(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'externalRef' => $this->externalRef,
            'text' => $this->text,
            'contentType' => $this->contentType,
            'parentId' => $this->parentId,
            'order' => $this->order,
            'meta' => $this->meta,
            'autoChunkSize' => $this->autoChunkSize,
            'generateEmbeddings' => $this->generateEmbeddings,
            'extractGraphEntities' => $this->extractGraphEntities,
            'userId' => $this->userId,
            'tags' => $this->tags,
            'silos' => $this->silos,
            'model' => $this->model,
            'user' => $this->user,
        ];
    }
}
