<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Exception;

use Throwable;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Exception\ExceptionInterface interface.
 * Root interface for internal exceptions.
 */
interface ExceptionInterface extends Throwable
{
    public function getMessage(): string;
}
