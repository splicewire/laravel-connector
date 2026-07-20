<?php

namespace Splicewire\Client\Data;

use Splicewire\CompositionSpineData\Wire\GroundingSnapshot as SpineGroundingSnapshot;

/**
 * Connector-side alias of the shared spine {@see SpineGroundingSnapshot} (ADR-0093). The vocabulary lives in
 * spine; this preserves the `Splicewire\Client\Data\GroundingSnapshot` type consumers reference.
 */
class GroundingSnapshot extends SpineGroundingSnapshot {}
