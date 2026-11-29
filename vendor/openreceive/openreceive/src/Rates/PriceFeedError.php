<?php

// License: MIT (openreceive/openreceive, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\OpenReceive\Rates;

/** A live price feed could not serve a usable rate (network, HTTP status, fail-closed refresh window). */
final class PriceFeedError extends \RuntimeException
{
}
