<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Middleware;

use OpenReceive\Magento\Vendor\WebSocket\Connection;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Middleware\ProcessTickInterface interface.
 * Interface for incoming middleware implementations.
 */
interface ProcessTickInterface extends MiddlewareInterface
{
    public function processTick(ProcessTickStack $stack, Connection $connection): void;
}
