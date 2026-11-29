<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Exception;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Exception\CloseException class.
 * Connection should close
 */
class CloseException extends Exception implements ControlInterface
{
    /** @var int<0, 4999>|null $status */
    protected int|null $status;
    protected string $content;

    /**
     * @param int<0, 4999>|null $status
     */
    public function __construct(int|null $status = null, string $content = '')
    {
        $this->status = $status;
        parent::__construct($content);
    }

    /**
     * @return int<0, 4999>
     */
    public function getCloseStatus(): int
    {
        return $this->status ?? 1000;
    }
}
