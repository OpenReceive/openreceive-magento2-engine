<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\PublicKey;

use Exception;
use OpenReceive\Magento\Vendor\FG\ASN1\Exception\ParserException;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Crypto\Key\PublicKeyInterface;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Math\GmpMathInterface;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Math\MathAdapterFactory;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\Point\PointSerializerInterface;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\Point\UncompressedPointSerializer;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\PublicKey\Der\Formatter;
use OpenReceive\Magento\Vendor\Mdanter\Ecc\Serializer\PublicKey\Der\Parser;

/**
 *
 * @link https://tools.ietf.org/html/rfc5480#page-3
 * @todo: review for full spec, should we support all prefixes here?
 */
class DerPublicKeySerializer implements PublicKeySerializerInterface
{

    const X509_ECDSA_OID = '1.2.840.10045.2.1';

    /**
     *
     * @var GmpMathInterface
     */
    private $adapter;

    /**
     *
     * @var Formatter
     */
    private $formatter;

    /**
     *
     * @var Parser
     */
    private $parser;

    /**
     * @param ?GmpMathInterface $adapter
     * @param ?PointSerializerInterface $pointSerializer
     */
    public function __construct(
        ?GmpMathInterface $adapter = null,
        ?PointSerializerInterface $pointSerializer = null
    ) {
        $this->adapter = $adapter ?: MathAdapterFactory::getAdapter();

        $this->formatter = new Formatter();
        $this->parser = new Parser($this->adapter, $pointSerializer ?: new UncompressedPointSerializer());
    }

    /**
     * @param  PublicKeyInterface $key
     * @return string
     * @throws Exception
     */
    public function serialize(PublicKeyInterface $key): string
    {
        return $this->formatter->format($key);
    }

    /**
     * @param PublicKeyInterface $key
     * @return string
     */
    public function getUncompressedKey(PublicKeyInterface $key): string
    {
        return $this->formatter->encodePoint($key->getPoint());
    }

    /**
     * {@inheritDoc}
     * @throws ParserException
     * @see PublicKeySerializerInterface::parse
     */
    public function parse(string $formattedKey): PublicKeyInterface
    {
        return $this->parser->parse($formattedKey);
    }
}
