<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Thread Message Completion
 *
 * Streams or returns a chat completion via the threads substrate.
 * When stream=true, emits SSE events; when stream=false, drains the turn and returns JSON.
 */
class CreateCompletion extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The ID of the thread.
     * @param  array<string, mixed>  $attachments
     */
    public function __construct(
        protected string $id,
        protected ?string $threadId = null,
        protected ?float $temperature = null,
        protected ?bool $stream = null,
        protected ?float $distanceThreshold = null,
        protected ?bool $clear = null,
        protected ?string $threadMessageId = null,
        protected ?string $role = null,
        protected ?string $content = null,
        protected ?string $userId = null,
        protected array $attachments = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/threads/{$this->id}/completions";
    }

    protected function defaultBody(): array
    {
        return [
            'threadId' => $this->threadId,
            'temperature' => $this->temperature,
            'stream' => $this->stream,
            'distanceThreshold' => $this->distanceThreshold,
            'clear' => $this->clear,
            'id' => $this->id,
            'threadMessageId' => $this->threadMessageId,
            'role' => $this->role,
            'content' => $this->content,
            'userId' => $this->userId,
            'attachments' => $this->attachments,
        ];
    }
}
