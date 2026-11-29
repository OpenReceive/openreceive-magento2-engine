<?php

// License: MIT (openreceive/openreceive, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\OpenReceive\Swap;

/** Optional runtime attachments the service wires onto providers that accept them (the real provider does; fakes need not). */
interface SwapProviderRuntime
{
    public function attachSwapCache(TransientCache $cache): void;

    public function attachWeightBudget(WeightBudget $budget): void;
}
