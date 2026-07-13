<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Thread\CreateThread;
use Splicewire\Client\Requests\Thread\CreateThreadMessage;
use Splicewire\Client\Requests\Thread\DeleteThread;
use Splicewire\Client\Requests\Thread\DeleteThreadMessage;
use Splicewire\Client\Requests\Thread\DeleteThreadMessages;
use Splicewire\Client\Requests\Thread\GetThread;
use Splicewire\Client\Requests\Thread\ListThreads;
use Splicewire\Client\Requests\Thread\ThreadMessageCompletion;
use Splicewire\Client\Requests\Thread\UpdateThread;
use Splicewire\Client\Requests\Thread\UpdateThreadMessage;
use Splicewire\Client\Resource;

class Thread extends Resource
{
    public function listThreads(): Response
    {
        return $this->connector->send(new ListThreads);
    }

    public function createThread(): Response
    {
        return $this->connector->send(new CreateThread);
    }

    /**
     * @param  string  $id  The ID of the thread.
     */
    public function getThread(string $id): Response
    {
        return $this->connector->send(new GetThread($id));
    }

    /**
     * @param  string  $id  The ID of the thread.
     */
    public function updateThread(string $id): Response
    {
        return $this->connector->send(new UpdateThread($id));
    }

    /**
     * @param  string  $id  The ID of the thread.
     */
    public function deleteThread(string $id): Response
    {
        return $this->connector->send(new DeleteThread($id));
    }

    /**
     * @param  string  $id  The ID of the thread.
     */
    public function deleteThreadMessages(string $id): Response
    {
        return $this->connector->send(new DeleteThreadMessages($id));
    }

    /**
     * @param  string  $id  The ID of the thread.
     */
    public function threadMessageCompletion(string $id): Response
    {
        return $this->connector->send(new ThreadMessageCompletion($id));
    }

    public function createThreadMessage(): Response
    {
        return $this->connector->send(new CreateThreadMessage);
    }

    /**
     * @param  string  $id  The ID of the thread message.
     */
    public function updateThreadMessage(string $id): Response
    {
        return $this->connector->send(new UpdateThreadMessage($id));
    }

    /**
     * @param  string  $id  The ID of the thread message.
     */
    public function deleteThreadMessage(string $id): Response
    {
        return $this->connector->send(new DeleteThreadMessage($id));
    }
}
