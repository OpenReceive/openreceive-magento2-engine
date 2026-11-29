<?php

// License: MIT (guzzlehttp/guzzle, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Magento\Vendor\GuzzleHttp;

use OpenReceive\Magento\Vendor\Psr\Http\Message\RequestInterface;
use OpenReceive\Magento\Vendor\Psr\Http\Message\ResponseInterface;

interface MessageFormatterInterface
{
    /**
     * Returns a formatted message string.
     *
     * @param RequestInterface       $request  Request that was sent
     * @param ResponseInterface|null $response Response that was received
     * @param \Throwable|null        $error    Exception that was received
     */
    public function format(RequestInterface $request, ?ResponseInterface $response = null, ?\Throwable $error = null): string;
}
