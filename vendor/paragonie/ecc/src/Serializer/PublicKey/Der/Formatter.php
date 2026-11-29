<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\PublicKey\Der;

use Exception;
use OpenReceive\Magento\Vendor\FG\ASN1\Universal\Sequence;
use OpenReceive\Magento\Vendor\FG\ASN1\Universal\ObjectIdentifier;
use OpenReceive\Magento\Vendor\FG\ASN1\Universal\BitString;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Primitives\PointInterface;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Crypto\Key\PublicKeyInterface;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Curves\NamedCurveFp;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\Util\CurveOidMapper;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\PublicKey\DerPublicKeySerializer;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\Point\PointSerializerInterface;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\Point\UncompressedPointSerializer;

class Formatter
{
    /**
     * @var UncompressedPointSerializer
     */
    private $pointSerializer;

    /**
     * Formatter constructor.
     * @param PointSerializerInterface|null $pointSerializer
     */
    public function __construct(?PointSerializerInterface $pointSerializer = null)
    {
        $this->pointSerializer = $pointSerializer ?: new UncompressedPointSerializer();
    }

    /**
     * @param PublicKeyInterface $key
     * @return string
     * @throws Exception
     */
    public function format(PublicKeyInterface $key): string
    {
        $curve = $key->getCurve();
        if (!($curve instanceof NamedCurveFp)) {
            throw new \RuntimeException('Not implemented for unnamed curves');
        }

        $sequence = new Sequence(
            new Sequence(
                new ObjectIdentifier(DerPublicKeySerializer::X509_ECDSA_OID),
                CurveOidMapper::getCurveOid($curve)
            ),
            new BitString($this->encodePoint($key->getPoint()))
        );

        return $sequence->getBinary();
    }

    /**
     * @param PointInterface $point
     * @return string
     */
    public function encodePoint(PointInterface $point): string
    {
        return $this->pointSerializer->serialize($point);
    }
}
