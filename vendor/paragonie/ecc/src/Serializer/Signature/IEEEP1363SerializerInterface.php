<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\Signature;

use OpenReceive\Magento\Vendor\Mdanter\Ecc\Crypto\Signature\SignatureInterface;

/**
 * Interface IEEEP1363SerializerInterface
 * @package Mdanter\Ecc\Serializer\Signature
 */
interface IEEEP1363SerializerInterface
{
    /**
     * @param SignatureInterface $signature
     * @return string
     */
    public function serialize(SignatureInterface $signature): string;

    /**
     * @param string $binary
     * @return SignatureInterface
     */
    public function parse(string $binary): SignatureInterface;
}
