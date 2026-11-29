<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Exception;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Exception\BadUriException class.
 * Thrown when invalid URI is provided.
 */
class BadUriException extends Exception implements HandlerLevelInterface
{
    public function __construct(string $message = 'Bad URI')
    {
        parent::__construct($message);
    }
}
