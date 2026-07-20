<?php

namespace Splicewire\Client\Data;

use Splicewire\CompositionSpineData\Wire\PublishNotification as SpinePublishNotification;

/**
 * Connector-side alias of the shared spine {@see SpinePublishNotification} (ADR-0093). The vocabulary lives in
 * spine; this preserves the `Splicewire\Client\Data\PublishNotification` type consumers reference.
 */
class PublishNotification extends SpinePublishNotification {}
