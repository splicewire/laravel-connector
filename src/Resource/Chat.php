<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Chat\ChatMessageCompletion;
use SpearGen\Client\Requests\Chat\CreateChat;
use SpearGen\Client\Requests\Chat\DeleteChat;
use SpearGen\Client\Requests\Chat\DeleteChatMessage;
use SpearGen\Client\Requests\Chat\DeleteChatMessages;
use SpearGen\Client\Requests\Chat\GetChat;
use SpearGen\Client\Requests\Chat\ListChats;
use SpearGen\Client\Requests\Chat\UpdateChat;
use SpearGen\Client\Requests\Chat\UpdateChatMessage;
use SpearGen\Client\Resource;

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
	public function chatMessageCompletion(string $id): Response
	{
		return $this->connector->send(new ChatMessageCompletion($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function deleteChatMessages(string $id): Response
	{
		return $this->connector->send(new DeleteChatMessages($id));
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
