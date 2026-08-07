<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Thread\CreateCompletion;
use Splicewire\Client\Requests\Thread\CreateThread;
use Splicewire\Client\Requests\Thread\DeleteMessage;
use Splicewire\Client\Requests\Thread\DeleteThread;
use Splicewire\Client\Requests\Thread\DeleteThreadMessage;
use Splicewire\Client\Requests\Thread\GetThread;
use Splicewire\Client\Requests\Thread\ListThread;
use Splicewire\Client\Requests\Thread\UpdateThread;
use Splicewire\Client\Requests\Thread\UpdateThreadMessage;
use Splicewire\Client\Resource;

class Thread extends Resource
{
    public function listThread(): Response
    {
        return $this->connector->send(new ListThread);
    }

    public function createThread(
        ?string $id = null,
        ?string $agentId = null,
        ?string $title = null,
        ?string $model = null,
        array $modelParams = [],
        array $tools = [],
        array $tags = [],
        array $silos = [],
        array $contextScopes = [],
        array $instructionFragments = [],
        array $fileFragments = [],
        array $messages = [],
    ): Response {
        return $this->connector->send(new CreateThread($id, $agentId, $title, $model, $modelParams, $tools, $tags, $silos, $contextScopes, $instructionFragments, $fileFragments, $messages));
    }

    public function getThread(string $id): Response
    {
        return $this->connector->send(new GetThread($id));
    }

    public function deleteThread(string $id): Response
    {
        return $this->connector->send(new DeleteThread($id));
    }

    public function updateThread(
        string $id,
        ?string $agentId = null,
        ?string $title = null,
        ?string $model = null,
        array $modelParams = [],
        array $tools = [],
        array $tags = [],
        array $silos = [],
        array $contextScopes = [],
        array $instructionFragments = [],
        array $fileFragments = [],
        array $messages = [],
    ): Response {
        return $this->connector->send(new UpdateThread($id, $agentId, $title, $model, $modelParams, $tools, $tags, $silos, $contextScopes, $instructionFragments, $fileFragments, $messages));
    }

    public function deleteMessage(string $id): Response
    {
        return $this->connector->send(new DeleteMessage($id));
    }

    public function createCompletion(
        string $id,
        ?string $threadId = null,
        ?float $temperature = null,
        ?bool $stream = null,
        ?float $distanceThreshold = null,
        ?bool $clear = null,
        ?string $threadMessageId = null,
        ?string $role = null,
        ?string $content = null,
        ?string $userId = null,
        array $attachments = [],
    ): Response {
        return $this->connector->send(new CreateCompletion($id, $threadId, $temperature, $stream, $distanceThreshold, $clear, $threadMessageId, $role, $content, $userId, $attachments));
    }

    public function updateThreadMessage(string $id, ?string $content = null): Response
    {
        return $this->connector->send(new UpdateThreadMessage($id, $content));
    }

    public function deleteThreadMessage(string $id): Response
    {
        return $this->connector->send(new DeleteThreadMessage($id));
    }
}
