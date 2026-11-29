<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Curves;

use OpenReceive\Magento\Vendor\Mdanter\Ecc\Math\GmpMathInterface;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Primitives\CurveFp;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Primitives\CurveParameters;

class NamedCurveFp extends CurveFp
{
    use OpensslTrait;

    /**
     * @var string
     */
    private $name;

    /**
     * @param string           $name
     * @param CurveParameters  $parameters
     * @param GmpMathInterface $adapter
     */
    public function __construct(string $name, CurveParameters $parameters, GmpMathInterface $adapter)
    {
        $this->name = $name;

        parent::__construct($parameters, $adapter);
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
}
