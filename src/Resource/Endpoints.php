<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Endpoints\ChatMessageAgentCompletion;
use Splicewire\Client\Resource;

class Endpoints extends Resource
{
    /**
     * @param  string  $id  The ID of the chat.
     */
    public function chatMessageAgentCompletion(string $id): Response
    {
        return $this->connector->send(new ChatMessageAgentCompletion($id));
    }

    /**
     * @todo Fix duplicated method name
     *
     * @param  string  $id  The ID of the chat.
     */
    public function chatMessageAgentCompletionDuplicate1(string $id): Response
    {
        return $this->connector->send(new ChatMessageAgentCompletion($id));
    }
}
