<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Exception;

use OpenReceive\Magento\Vendor\Phrity\Net\Uri;

/**
 * OpenReceive\Magento\Vendor\WebSocket\Exception\ReconnectException class.
 * Reconnect requested.
 */
class ReconnectException extends Exception implements ControlInterface
{
    private Uri|null $uri;

    public function __construct(Uri|null $uri = null)
    {
        $this->uri = $uri;
        parent::__construct("Reconnect requested" . ($uri ? ": {$uri}" : ''));
    }

    public function getUri(): Uri|null
    {
        return $this->uri;
    }
}
