<?php

// License: MIT (guzzlehttp/guzzle, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Magento\Vendor\GuzzleHttp;

final class TransportSharing
{
    public const NONE = 'none';
    public const HANDLER_PREFER = 'handler_prefer';
    public const HANDLER_REQUIRE = 'handler_require';

    private function __construct()
    {
    }
}
