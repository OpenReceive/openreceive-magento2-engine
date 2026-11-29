<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Message;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Message\Pong class.
 * A Pong WebSocket message.
 */
class Pong extends Message
{
    protected string $opcode = 'pong';
}
