<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);
namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Primitives;

use OpenReceive\Magento\Vendor\Mdanter\Ecc\Optimized\OptimizedCurveOpsInterface;

/**
 * This refers to an elliptic curve for which we provide an optimized,
 * constant-time optimization for its operations.
 *
 */
interface OptimizedCurveInterface
{
    public function setOptimizedCurveOps(OptimizedCurveOpsInterface $ops): self;
    public function getOptimizedCurveOps(): OptimizedCurveOpsInterface;
}
