<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);
namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Curves;

use OpenReceive\Magento\Vendor\Mdanter\Ecc\Optimized\OptimizedCurveOpsInterface;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Primitives\OptimizedCurveInterface;

class OptimizedCurveFp extends NamedCurveFp implements OptimizedCurveInterface
{
    /**
     * @var ?OptimizedCurveOpsInterface $optimizedOps
     */
    private $optimizedOps;

    public function setOptimizedCurveOps(OptimizedCurveOpsInterface $ops): OptimizedCurveInterface
    {
        $this->optimizedOps = $ops;
        return $this;
    }

    public function getOptimizedCurveOps(): OptimizedCurveOpsInterface
    {
        if (is_null($this->optimizedOps)) {
            throw new \TypeError('Optimized ops was not set');
        }
        return $this->optimizedOps;
    }
}
