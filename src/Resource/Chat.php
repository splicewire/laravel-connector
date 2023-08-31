<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Chat\CreateAchat;
use SpearGen\Client\Requests\Chat\DeleteAchat;
use SpearGen\Client\Requests\Chat\DeleteAchatMessage;
use SpearGen\Client\Requests\Chat\DeleteChatMessages;
use SpearGen\Client\Requests\Chat\GenerateAchatMessageResponseIfYouPostAnAssistantMessageItWillRegenerateTheMessageUsingTheThreadUpToThePreviousUserMessage;
use SpearGen\Client\Requests\Chat\GetAchat;
use SpearGen\Client\Requests\Chat\ListChatsFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples;
use SpearGen\Client\Requests\Chat\UpdateAchat;
use SpearGen\Client\Requests\Chat\UpdateAchatMessage;
use SpearGen\Client\Resource;

class Chat extends Resource
{
	public function listChatsFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples(
	): Response
	{
		return $this->connector->send(new ListChatsFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples());
	}


	public function createAchat(): Response
	{
		return $this->connector->send(new CreateAchat());
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function getAchat(string $id): Response
	{
		return $this->connector->send(new GetAchat($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function updateAchat(string $id): Response
	{
		return $this->connector->send(new UpdateAchat($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function deleteAchat(string $id): Response
	{
		return $this->connector->send(new DeleteAchat($id));
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function generateAchatMessageResponseIfYouPostAnAssistantMessageItWillRegenerateTheMessageUsingTheThreadUpToThePreviousUserMessage(
		string $id,
	): Response
	{
		return $this->connector->send(new GenerateAchatMessageResponseIfYouPostAnAssistantMessageItWillRegenerateTheMessageUsingTheThreadUpToThePreviousUserMessage($id));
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
	public function updateAchatMessage(string $id): Response
	{
		return $this->connector->send(new UpdateAchatMessage($id));
	}


	/**
	 * @param string $id The ID of the chat message.
	 */
	public function deleteAchatMessage(string $id): Response
	{
		return $this->connector->send(new DeleteAchatMessage($id));
	}
}
