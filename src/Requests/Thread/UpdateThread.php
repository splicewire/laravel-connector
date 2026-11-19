<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update Thread
 */
class UpdateThread extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the thread.
     * @param  array<string, mixed>  $modelParams
     * @param  array<string, mixed>  $tools
     * @param  array<string, mixed>  $tags
     * @param  array<string, mixed>  $silos
     * @param  array<string, mixed>  $contextScopes
     * @param  array<string, mixed>  $instructionFragments
     * @param  array<string, mixed>  $fileFragments
     * @param  array<string, mixed>  $messages
     */
    public function __construct(
        protected string $id,
        protected ?string $agentId = null,
        protected ?string $title = null,
        protected ?string $model = null,
        protected ?array $modelParams = null,
        protected ?array $tools = null,
        protected ?array $tags = null,
        protected ?array $silos = null,
        protected ?array $contextScopes = null,
        protected ?array $instructionFragments = null,
        protected ?array $fileFragments = null,
        protected ?array $messages = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/threads/{$this->id}";
    }

    protected function defaultBody(): array
    {
        return [
            'id' => $this->id,
            'agentId' => $this->agentId,
            'title' => $this->title,
            'model' => $this->model,
            'modelParams' => $this->modelParams,
            'tools' => $this->tools,
            'tags' => $this->tags,
            'silos' => $this->silos,
            'contextScopes' => $this->contextScopes,
            'instructionFragments' => $this->instructionFragments,
            'fileFragments' => $this->fileFragments,
            'messages' => $this->messages,
        ];
    }
}
