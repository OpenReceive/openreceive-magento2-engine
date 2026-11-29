<?php

// License: MIT (phrity/comparison, bundled by OpenReceive; see its LICENSE file).

/**
 * File for IncomparableException.
 * @package Phrity > Comparison
 */

namespace OpenReceive\Magento\Vendor\Phrity\Comparison;

use InvalidArgumentException;

/**
 * Exception that should be thrown when instances can not be compared.
 */
class IncomparableException extends InvalidArgumentException
{
}
