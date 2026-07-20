<?php

namespace Splicewire\Client\Data;

use Splicewire\CompositionSpineData\Wire\GroundingQuery as SpineGroundingQuery;

/**
 * Connector-side alias of the shared spine {@see SpineGroundingQuery} (ADR-0093). The vocabulary lives in
 * spine; this preserves the `Splicewire\Client\Data\GroundingQuery` type consumers reference.
 */
class GroundingQuery extends SpineGroundingQuery {}
