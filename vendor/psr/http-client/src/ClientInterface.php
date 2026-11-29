<?php

// License: MIT (psr/http-client, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Magento\Vendor\Psr\Http\Client;

use OpenReceive\Magento\Vendor\Psr\Http\Message\RequestInterface;
use OpenReceive\Magento\Vendor\Psr\Http\Message\ResponseInterface;

interface ClientInterface
{
    /**
     * Sends a PSR-7 request and returns a PSR-7 response.
     *
     * @param RequestInterface $request
     *
     * @return ResponseInterface
     *
     * @throws \OpenReceive\Magento\Vendor\Psr\Http\Client\ClientExceptionInterface If an error happens while processing the request.
     */
    public function sendRequest(RequestInterface $request): ResponseInterface;
}
