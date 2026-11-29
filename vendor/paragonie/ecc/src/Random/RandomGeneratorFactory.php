<?php

// License: MIT (paragonie/ecc, bundled by OpenReceive; see its LICENSE file).
declare(strict_types=1);
namespace OpenReceive\Magento\Vendor\Mdanter\Ecc\Random;

use OpenReceive\Magento\Vendor\Mdanter\Ecc\Crypto\Key\PrivateKeyInterface;

use OpenReceive\Magento\Vendor\Mdanter\Ecc\Math\MathAdapterFactory;

class RandomGeneratorFactory
{
    /**
     * @param bool $debug
     * @return DebugDecorator|RandomNumberGeneratorInterface
     */
    public static function getRandomGenerator(bool $debug = false): RandomNumberGeneratorInterface
    {
        return self::wrapAdapter(
            new RandomNumberGenerator(
                MathAdapterFactory::getAdapter($debug)
            ),
            'random_bytes',
            $debug
        );
    }

    /**
     * @param PrivateKeyInterface $privateKey
     * @param \GMP                $messageHash
     * @param string              $algorithm
     * @param bool                $debug
     * @param bool                $fullDigest
     * @return DebugDecorator|RandomNumberGeneratorInterface
     */
    public static function getHmacRandomGenerator(
        PrivateKeyInterface $privateKey,
        \GMP $messageHash,
        string $algorithm,
        bool $debug = false,
        bool $fullDigest = false
    ): RandomNumberGeneratorInterface {
        return self::wrapAdapter(
            new HmacRandomNumberGenerator(
                MathAdapterFactory::getAdapter($debug),
                $privateKey,
                $messageHash,
                $algorithm,
                $fullDigest
            ),
            'rfc6979',
            $debug
        );
    }

    /**
     * @param RandomNumberGeneratorInterface $generator
     * @param string                         $name
     * @param bool                           $debug
     * @return DebugDecorator|RandomNumberGeneratorInterface
     */
    private static function wrapAdapter(RandomNumberGeneratorInterface $generator, string $name, bool $debug = false): RandomNumberGeneratorInterface
    {
        if ($debug === true) {
            return new DebugDecorator($generator, $name);
        }

        return $generator;
    }
}
