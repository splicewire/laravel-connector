<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\MediaRef;
use Splicewire\Client\Requests\Fragments\CreateAttach;
use Splicewire\Client\Requests\Fragments\CreateFragment;
use Splicewire\Client\Requests\Fragments\CreateIngest;
use Splicewire\Client\Requests\Fragments\DeleteFragment;
use Splicewire\Client\Requests\Fragments\GetFragment;
use Splicewire\Client\Requests\Fragments\GetIngestRun;
use Splicewire\Client\Requests\Fragments\ListFragment;
use Splicewire\Client\Requests\Fragments\UpdateFragment;
use Splicewire\Client\Resource;

class Fragments extends Resource
{
    /**
     * Ingest a file — PDF or spreadsheet, one endpoint (api-surface-coherence 06). A PDF responds 200
     * with its Fragments; a spreadsheet responds 202 with an ingest run to poll via
     * {@see self::getIngestRun()}.
     *
     * @param  mixed  $file  The file contents (string, resource, or StreamInterface).
     */
    public function ingestFile(mixed $file, string $fileName): Response
    {
        return $this->connector->send(new CreateIngest($file, $fileName));
    }

    /**
     * @param  string  $id  The ID of the ingest run.
     */
    public function getIngestRun(string $id): Response
    {
        return $this->connector->send(new GetIngestRun($id));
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
        return $this->connector->send(new ListFragment);
    }

    public function createFragment(): Response
    {
        return $this->connector->send(new CreateFragment);
    }

    /**
     * Attach a file as an Attachment Fragment (multipart `file`) — the
     * guide-upload seam. The response surfaces the attached media records.
     *
     * @param  mixed  $file  The file contents (string, resource, or StreamInterface).
     */
    public function attachMedia(mixed $file, string $fileName): Response
    {
        return $this->connector->send(new CreateAttach($file, $fileName));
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
