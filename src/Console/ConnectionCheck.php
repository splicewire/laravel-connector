<?php

namespace Splicewire\Client\Console;

/**
 * What `splicewire:connect --check` asks of the package that owns the pairing. The connector writes a credential but
 * does not know where a host keeps it or what the host can read with it, so the host package binds this contract.
 * The satellite binds a check that reads what its pairing can reach (ux-walkthrough UX-04): that facet listing is a
 * developer read, not product.
 */
interface ConnectionCheck
{
    public function check(): ConnectionCheckResult;
}
