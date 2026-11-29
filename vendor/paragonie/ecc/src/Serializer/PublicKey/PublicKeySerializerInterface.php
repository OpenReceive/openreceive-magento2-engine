<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\PublicKey;

use OpenReceive\Magento\Vendor\Mdanter\Ecc\Crypto\Key\PublicKeyInterface;

interface PublicKeySerializerInterface
{
    /**
     * @param  PublicKeyInterface $key
     * @return string
     */
    public function serialize(PublicKeyInterface $key): string;

    /**
     * @param  string $formattedKey
     * @return PublicKeyInterface
     */
    public function parse(string $formattedKey): PublicKeyInterface;
}
