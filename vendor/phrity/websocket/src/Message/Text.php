<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Message;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Message\Text class.
 * A Text WebSocket message.
 */
class Text extends Message
{
    protected string $opcode = 'text';

    public function isCompressed(): bool
    {
        return $this->compress;
    }

    public function setCompress(bool $compress): void
    {
        $this->compress = $compress;
    }
}
