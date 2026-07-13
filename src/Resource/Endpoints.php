<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Endpoints\ChatMessageAssistantCompletion;
use Splicewire\Client\Resource;

class Endpoints extends Resource
{
    /**
     * @param  string  $id  The ID of the chat.
     */
    public function chatMessageAssistantCompletion(string $id): Response
    {
        return $this->connector->send(new ChatMessageAssistantCompletion($id));
    }

    /**
     * @todo Fix duplicated method name
     *
     * @param  string  $id  The ID of the chat.
     */
    public function chatMessageAssistantCompletionDuplicate1(string $id): Response
    {
        return $this->connector->send(new ChatMessageAssistantCompletion($id));
    }
}
