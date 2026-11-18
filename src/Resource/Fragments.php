<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\MediaRef;
use Splicewire\Client\Requests\Fragments\CreateAttach;
use Splicewire\Client\Requests\Fragments\CreateFragment;
use Splicewire\Client\Requests\Fragments\CreateIngest;
use Splicewire\Client\Requests\Fragments\DeleteFragment;
use Splicewire\Client\Requests\Fragments\GetFragment;
use Splicewire\Client\Requests\Fragments\GetIngestRun;
use Splicewire\Client\Requests\Fragments\ListFragment;
use Splicewire\Client\Requests\Fragments\UpdateFragment;
use Splicewire\Client\Resource;

class Fragments extends Resource
{
    public function getIngestRun(string $id): Response
    {
        return $this->connector->send(new GetIngestRun($id));
    }

    public function ingestFile(
        mixed $file,
        string $fileName,
        array $tags = [],
        array $silos = [],
        ?string $source = null,
        ?string $sourceType = null,
        ?int $autoChunkSize = null,
    ): Response {
        return $this->connector->send(new CreateIngest($file, $fileName, $tags, $silos, $source, $sourceType, $autoChunkSize));
    }

    public function attachMedia(mixed $file, string $fileName, array $tags = []): Response
    {
        return $this->connector->send(new CreateAttach($file, $fileName, $tags));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function attach(mixed $file, string $fileName, array $tags = []): MediaRef
    {
        return MediaRef::fromResponse($this->attachMedia($file, $fileName, $tags));
    }

    public function listFragments(
        ?string $sort = null,
        ?string $include = null,
        ?int $page = null,
        ?int $perPage = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListFragment($sort, $include, $page, $perPage, $filter));
    }

    public function createFragment(
        ?string $id = null,
        ?string $name = null,
        ?string $slug = null,
        ?string $externalRef = null,
        ?string $text = null,
        ?string $contentType = null,
        ?string $parentId = null,
        ?int $order = null,
        ?array $meta = null,
        ?int $autoChunkSize = null,
        ?bool $generateEmbeddings = null,
        ?bool $extractGraphEntities = null,
        ?string $userId = null,
        ?array $tags = null,
        ?array $silos = null,
        ?string $model = null,
        ?string $user = null,
    ): Response {
        return $this->connector->send(new CreateFragment($id, $name, $slug, $externalRef, $text, $contentType, $parentId, $order, $meta, $autoChunkSize, $generateEmbeddings, $extractGraphEntities, $userId, $tags, $silos, $model, $user));
    }

    public function getFragment(string $id): Response
    {
        return $this->connector->send(new GetFragment($id));
    }

    public function updateFragment(
        string $id,
        ?string $name = null,
        ?string $slug = null,
        ?string $externalRef = null,
        ?string $text = null,
        ?string $contentType = null,
        ?string $parentId = null,
        ?int $order = null,
        ?array $meta = null,
        ?int $autoChunkSize = null,
        ?bool $generateEmbeddings = null,
        ?bool $extractGraphEntities = null,
        ?string $userId = null,
        ?array $tags = null,
        ?array $silos = null,
        ?string $model = null,
        ?string $user = null,
    ): Response {
        return $this->connector->send(new UpdateFragment($id, $name, $slug, $externalRef, $text, $contentType, $parentId, $order, $meta, $autoChunkSize, $generateEmbeddings, $extractGraphEntities, $userId, $tags, $silos, $model, $user));
    }

    public function deleteFragment(string $id): Response
    {
        return $this->connector->send(new DeleteFragment($id));
    }
}
