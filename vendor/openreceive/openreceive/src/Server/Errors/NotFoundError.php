<?php

// License: MIT (openreceive/openreceive, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\OpenReceive\Server\Errors;

/** 404 — the reference or payment attempt was not found. */
final class NotFoundError extends HttpError
{
    public function __construct(string $message = 'Not found.')
    {
        parent::__construct(404, 'NOT_FOUND', $message);
    }
}
