<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Middleware;

use OpenReceive\Magento\Vendor\WebSocket\Connection;
use OpenReceive\Magento\Vendor\WebSocket\Message\Message;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Middleware\ProcessOutgoingInterface interface.
 * Interface for outgoing middleware implementations.
 */
interface ProcessOutgoingInterface extends MiddlewareInterface
{
    /**
     * @template T of Message
     * @param T $message
     * @return T
     */
    public function processOutgoing(ProcessStack $stack, Connection $connection, Message $message): Message;
}
