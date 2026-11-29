<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Optimized;

use GMP;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Primitives\PointInterface;

interface OptimizedCurveOpsInterface
{
    public function scalarMult(
        #[\SensitiveParameter]
        GMP $scalar,
        #[\SensitiveParameter]
        PointInterface $point
    ): PointInterface;

    public function scalarMultBase(
        #[\SensitiveParameter]
        GMP $scalar
    ): PointInterface;

    public function addPoints(
        #[\SensitiveParameter]
        PointInterface $a,
        #[\SensitiveParameter]
        PointInterface $b
    ): PointInterface;

    public function doublePoint(
        #[\SensitiveParameter]
        PointInterface $point
    ): PointInterface;

    public function modInverse(
        #[\SensitiveParameter]
        GMP $scalar
    ): GMP;
}
