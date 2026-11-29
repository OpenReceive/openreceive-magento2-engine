<?php

// License: MIT (phrity/net-stream, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Magento\Vendor\Phrity\Net;

/**
 * StreamContainerInterface.
 */
interface StreamContainerInterface
{
    /**
     * @return StreamInterface
     */
    public function getStream(): StreamInterface;
}
