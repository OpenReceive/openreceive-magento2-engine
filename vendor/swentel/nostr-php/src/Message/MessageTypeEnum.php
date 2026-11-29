<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\swentel\nostr\Message;

/**
 * Enum with message types.
 */
enum MessageTypeEnum: string
{
    case EVENT = 'EVENT';
    case REQUEST = 'REQ';
    case CLOSE = 'CLOSE';
    case AUTH = 'AUTH';
}
