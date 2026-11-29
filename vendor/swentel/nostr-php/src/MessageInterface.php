<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\swentel\nostr;

use OpenReceive\Magento\Vendor\swentel\nostr\Message\MessageTypeEnum;

interface MessageInterface
{
    /**
     * @param MessageTypeEnum $type
     * @return void
     */
    public function setType(MessageTypeEnum $type): void;

    /**
     * Generate the message ready to be sent to a relay.
     *
     * @return string
     */
    public function generate(): string;
}
