<?php

// License: MIT (dsbaars/nostr-php-nwc, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\dsbaars\nostr\Nip47\Exception;

use Exception;

/**
 * Base exception class for all NWC-related exceptions.
 */
class NwcException extends Exception
{
    public function __construct(string $message = "", int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
