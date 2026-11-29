<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Http;

use OpenReceive\Magento\Vendor\Nyholm\Psr7\ServerRequest as NyholmServerRequest;
use OpenReceive\Magento\Vendor\Psr\Http\Message\{
    ServerRequestInterface,
    UriInterface
};

/**
 * OpenReceive\Magento\Vendor\WebSocket\Http\ServerRequest class.
 * Only used for handshake procedure.
 * @deprecated To be removed in v4, use Nyholm directly instead
 * @phpstan-ignore class.extendsFinalByPhpDoc
 */
class ServerRequest extends NyholmServerRequest implements ServerRequestInterface
{
    public function __construct(string $method = 'GET', UriInterface|string $uri = '')
    {
        parent::__construct($method, $uri);
    }
}
