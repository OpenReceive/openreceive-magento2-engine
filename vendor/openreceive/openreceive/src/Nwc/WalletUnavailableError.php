<?php

// License: MIT (openreceive/openreceive, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\OpenReceive\Nwc;

use OpenReceive\Magento\Vendor\OpenReceive\Server\Errors\HttpError;

/** 503 WALLET_UNAVAILABLE — the wallet or relay could not be reached. */
final class WalletUnavailableError extends HttpError
{
    public function __construct(string $message = 'NWC wallet service is unavailable.')
    {
        parent::__construct(503, 'WALLET_UNAVAILABLE', $message, retryable: true);
    }
}
