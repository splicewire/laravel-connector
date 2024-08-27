<?php

namespace Splicewire\Client\Resource;

use Saloon\Contracts\Response;
use Splicewire\Client\Requests\Chat\ChatMessageCompletion;
use Splicewire\Client\Requests\Chat\ChatMessageCompletionOriginal;
use Splicewire\Client\Requests\Chat\CreateChat;
use Splicewire\Client\Requests\Chat\CreateChatMessage;
use Splicewire\Client\Requests\Chat\DeleteChat;
use Splicewire\Client\Requests\Chat\DeleteChatMessage;
use Splicewire\Client\Requests\Chat\DeleteChatMessages;
use Splicewire\Client\Requests\Chat\GetChat;
use Splicewire\Client\Requests\Chat\ListChats;
use Splicewire\Client\Requests\Chat\UpdateChat;
use Splicewire\Client\Requests\Chat\UpdateChatMessage;
use Splicewire\Client\Resource;

class Chat extends Resource
{
	public function listChats(): Response
	{
		return $this->connector->send(new ListChats());
	}


	public function createChat(): Response
	{
		return $this->connector->send(new CreateChat());
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function getChat(string $id): Response
	{
		return $this->connector->send(new GetChat($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function updateChat(string $id): Response
	{
		return $this->connector->send(new UpdateChat($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function deleteChat(string $id): Response
	{
		return $this->connector->send(new DeleteChat($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function chatMessageCompletionOriginal(string $id): Response
	{
		return $this->connector->send(new ChatMessageCompletionOriginal($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function deleteChatMessages(string $id): Response
	{
		return $this->connector->send(new DeleteChatMessages($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function chatMessageCompletion(string $id): Response
	{
		return $this->connector->send(new ChatMessageCompletion($id));
	}


	/**
	 * @todo Fix duplicated method name
	 * @param string $id The ID of the chat.
	 */
	public function chatMessageCompletionDuplicate1(string $id): Response
	{
		return $this->connector->send(new ChatMessageCompletion($id));
	}


	public function createChatMessage(): Response
	{
		return $this->connector->send(new CreateChatMessage());
	}


	/**
	 * @param string $id The ID of the chat message.
	 */
	public function updateChatMessage(string $id): Response
	{
		return $this->connector->send(new UpdateChatMessage($id));
	}


	/**
	 * @param string $id The ID of the chat message.
	 */
	public function deleteChatMessage(string $id): Response
	{
		return $this->connector->send(new DeleteChatMessage($id));
	}
}
