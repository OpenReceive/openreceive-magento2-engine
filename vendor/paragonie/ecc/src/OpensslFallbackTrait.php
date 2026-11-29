<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);
namespace OpenReceive\Magento\Vendor\Mdanter\Ecc;

trait OpensslFallbackTrait
{
    protected $disableOpenssl = false;

    public function disableOpenssl(): self
    {
        $this->disableOpenssl = true;
        return $this;
    }

    public function enableOpenssl(): self
    {
        $this->disableOpenssl = false;
        return $this;
    }
}
