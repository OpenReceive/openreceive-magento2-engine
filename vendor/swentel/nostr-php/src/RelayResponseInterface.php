<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\swentel\nostr;

interface RelayResponseInterface
{
    /**
     * @param array $response
     * @param string $type
     * @return mixed
     */
    public static function createResponse(array $response, string $type): mixed;

    /**
     * @param array $response
     * @return mixed
     */
    public static function create(array $response): mixed;

    /**
     * Returns whether the request was successful.
     *
     * @return bool
     */
    public function isSuccess(): bool;
}
