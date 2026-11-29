<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\swentel\nostr\RelayResponse;

class RelayResponseEose extends RelayResponse
{
    public string $subscriptionId;

    public function __construct($response)
    {
        parent::__construct($response);
        $this->subscriptionId = $response[1];
    }
}
