<?php

// License: ISC (phrity/websocket, bundled by OpenReceive; see its LICENSE file).

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 *
 * This file is part of Websocket PHP and is free software under the ISC License.
 * License text: https://raw.githubusercontent.com/sirn-se/websocket-php/master/COPYING.md
 */

namespace OpenReceive\Magento\Vendor\WebSocket\Middleware;

use OpenReceive\Magento\Vendor\Phrity\Net\Uri;
use OpenReceive\Magento\Vendor\Psr\Http\Message\{
    MessageInterface,
    ResponseInterface,
};
use OpenReceive\Magento\Vendor\Psr\Log\{
    LoggerInterface,
    LoggerAwareInterface,
};
use Stringable;
use OpenReceive\Magento\Vendor\WebSocket\{
    Configuration,
    Connection,
};
use OpenReceive\Magento\Vendor\WebSocket\Exception\{
    HandshakeException,
    ReconnectException,
};
use OpenReceive\Magento\Vendor\WebSocket\Trait\{
    ConfigurationTrait,
    StringableTrait,
};

/**
 * OpenReceive\Magento\Vendor\WebSocket\Middleware\CloseHandler class.
 * Handles close procedure.
 */
class FollowRedirect implements LoggerAwareInterface, ProcessHttpIncomingInterface, Stringable
{
    use ConfigurationTrait;
    use StringableTrait;

    private const SCOPE = 'follow-redirect';

    private int $limit;
    private int $attempts = 1;

    public function __construct(int $limit = 10)
    {
        $this->limit = $limit;
        $this->initConfiguration();
    }

    /**
     * Set logger.
     * @param LoggerInterface $logger
     * @deprecated Will be removed in future version, retrieved from Configuration instead
     */
    public function setLogger(LoggerInterface $logger): void
    {
        $this->configuration->setLogger($logger);
    }

    /**
     * @throws HandshakeException
     * @throws ReconnectException
     */
    public function processHttpIncoming(ProcessHttpStack $stack, Connection $connection): MessageInterface
    {
        $message = $stack->handleHttpIncoming();
        if (
            $message instanceof ResponseInterface
            && $message->getStatusCode() >= 300
            && $message->getStatusCode() < 400
            && $locationHeader = $message->getHeaderLine('Location')
        ) {
            $context = [
                'scope' => self::SCOPE,
                'connection' => $connection->getIdentity(),
                'attempts' => $this->attempts,
                'limit' => $this->limit,
                'status' => $message->getStatusCode(),
                'location' => $locationHeader,
            ];
            if ($this->attempts > $this->limit) {
                $this->configuration->getLogger()->warning("[{scope}] Too many redirect attempts, giving up", $context);
                throw new HandshakeException("Too many redirect attempts, giving up", $message);
            }
            $this->attempts++;
            $this->configuration->getLogger()->info("[{scope}] Redirect {status} to {location}", $context);
            throw new ReconnectException(new Uri($locationHeader));
        }
        return $message;
    }
}
