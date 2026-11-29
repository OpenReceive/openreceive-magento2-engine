<?php

// License: MIT (dsbaars/nostr-php-nwc, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\dsbaars\nostr\Nip47\Exception;

/**
 * Exception thrown when client is rate limited.
 */
class RateLimitedException extends NwcException
{
    public function __construct(string $message = "Rate limited", int $code = 0, ?\Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
