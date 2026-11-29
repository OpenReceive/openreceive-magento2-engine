<?php

// License: MIT (openreceive/openreceive, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\OpenReceive\Nwc;

/** A throwable carrying a canonical or wallet error code string, read by Errors::normalizeWalletError. */
interface CodedError extends \Throwable
{
    public function errorCode(): string;
}
