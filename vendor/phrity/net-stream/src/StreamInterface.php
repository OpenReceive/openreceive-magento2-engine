<?php

// License: MIT (phrity/net-stream, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Magento\Vendor\Phrity\Net;

use OpenReceive\Magento\Vendor\Psr\Http\Message\StreamInterface as PsrStreamInterface;

/**
 * StreamInterface.
 */
interface StreamInterface extends PsrStreamInterface
{
    /**
     * @return Context
     */
    public function getContext(): Context;

    /**
     * @return resource|null
     */
    public function getResource(): mixed;
}
