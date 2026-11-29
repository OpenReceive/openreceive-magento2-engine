<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\Signature;

use OpenReceive\Magento\Vendor\FG\ASN1\Exception\ParserException;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Crypto\Signature\SignatureInterface;

interface DerSignatureSerializerInterface
{
    /**
     * @param SignatureInterface $signature
     * @return string
     */
    public function serialize(SignatureInterface $signature): string;

    /**
     * @param string $binary
     * @return SignatureInterface
     * @throws ParserException
     */
    public function parse(string $binary): SignatureInterface;
}
