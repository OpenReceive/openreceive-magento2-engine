<?php

// License: MIT (openreceive/openreceive, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\OpenReceive\Hosts;

use OpenReceive\Magento\Vendor\OpenReceive\PaymentSettlement;

/** Optional: runs after the settlement transaction COMMITTED, best-effort (a throw is logged, never retried). */
interface AfterPaid
{
    public function afterPaid(PaymentSettlement $settlement): void;
}
