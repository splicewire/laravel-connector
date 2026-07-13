<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\MediaRef;
use Splicewire\Client\Requests\Fragments\AttachMedia;
use Splicewire\Client\Requests\Fragments\CreateFragment;
use Splicewire\Client\Requests\Fragments\DeleteFragment;
use Splicewire\Client\Requests\Fragments\GetFragment;
use Splicewire\Client\Requests\Fragments\GetUploadStatus;
use Splicewire\Client\Requests\Fragments\ListFragments;
use Splicewire\Client\Requests\Fragments\UpdateFragment;
use Splicewire\Client\Requests\Fragments\UploadSpreadsheet;
use Splicewire\Client\Resource;

class Fragments extends Resource
{
    public function uploadSpreadsheet(): Response
    {
        return $this->connector->send(new UploadSpreadsheet);
    }

    /**
     * @param  string  $id  The ID of the upload.
     */
    public function getUploadStatus(string $id): Response
    {
        return $this->connector->send(new GetUploadStatus($id));
    }

    /**
     * @param  string  $id  The ID of the fragment.
     */
    public function getFragment(string $id): Response
    {
        return $this->connector->send(new GetFragment($id));
    }

    /**
     * @param  string  $id  The ID of the fragment.
     */
    public function updateFragment(string $id): Response
    {
        return $this->connector->send(new UpdateFragment($id));
    }

    /**
     * @param  string  $id  The ID of the fragment.
     */
    public function deleteFragment(string $id): Response
    {
        return $this->connector->send(new DeleteFragment($id));
    }

    public function listFragments(): Response
    {
        return $this->connector->send(new ListFragments);
    }

    public function createFragment(): Response
    {
        return $this->connector->send(new CreateFragment);
    }

    /**
     * @todo Fix duplicated method name
     */
    public function uploadSpreadsheetDuplicate1(): Response
    {
        return $this->connector->send(new UploadSpreadsheet);
    }

    /**
     * Attach a file as an Attachment Fragment (multipart `file`) — the
     * guide-upload seam. The response surfaces the attached media records.
     *
     * @param  mixed  $file  The file contents (string, resource, or StreamInterface).
     */
    public function attachMedia(mixed $file, string $fileName): Response
    {
        return $this->connector->send(new AttachMedia($file, $fileName));
    }

    /**
     * Typed attach — the first attached media record; its uuid is the reference
     * cells carry thereafter (e.g. a music cell's melody_ref).
     *
     * @param  mixed  $file  The file contents (string, resource, or StreamInterface).
     */
    public function attach(mixed $file, string $fileName): MediaRef
    {
        return MediaRef::fromResponse($this->attachMedia($file, $fileName));
    }
}
