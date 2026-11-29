<?php

// License: MIT (psr/http-server-handler, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Magento\Vendor\Psr\Http\Server;

use OpenReceive\Magento\Vendor\Psr\Http\Message\ResponseInterface;
use OpenReceive\Magento\Vendor\Psr\Http\Message\ServerRequestInterface;

/**
 * Handles a server request and produces a response.
 *
 * An HTTP request handler process an HTTP request in order to produce an
 * HTTP response.
 */
interface RequestHandlerInterface
{
    /**
     * Handles a request and produces a response.
     *
     * May call other collaborating code to generate the response.
     */
    public function handle(ServerRequestInterface $request): ResponseInterface;
}
