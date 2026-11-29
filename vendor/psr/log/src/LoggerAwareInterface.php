<?php

// License: MIT (psr/log, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Magento\Vendor\Psr\Log;

/**
 * Describes a logger-aware instance.
 */
interface LoggerAwareInterface
{
    /**
     * Sets a logger instance on the object.
     */
    public function setLogger(LoggerInterface $logger): void;
}
