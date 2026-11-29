<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\swentel\nostr\Nip19;

/**
 * Enum with TLV types.
 */
enum TLVEnum: int
{
    case Special = 0;
    case Relay   = 1;
    case Author  = 2;
    case Kind    = 3;
}
