<?php

// License: MIT (phrity/comparison, bundled by OpenReceive; see its LICENSE file).

/**
 * File for Equalable inteface.
 * @package Phrity > Comparison
 */

namespace OpenReceive\Magento\Vendor\Phrity\Comparison;

/**
 * Interface for equalable instances.
 */
interface Equalable
{
    /**
     * If $this is equal to $that.
     * @param  mixed $that            The instance to compare with
     * @return boolean                True if $this is equal to $that
     * @throws IncomparableException  Must throw if $this can not be compared with $that
     */
    public function equals(mixed $that): bool;
}
