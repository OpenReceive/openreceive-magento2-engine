<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Message;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Message\Ping class.
 * A Ping WebSocket message.
 */
class Ping extends Message
{
    protected string $opcode = 'ping';
}
