<?php

// License: MIT (openreceive/openreceive, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\OpenReceive\Server\Errors;

/** 415 — body-bearing routes accept application/json only (the CSRF-equivalent on cookie mounts). */
final class UnsupportedMediaTypeError extends HttpError
{
    public function __construct(string $message = 'Request content type must be application/json.')
    {
        parent::__construct(415, 'INVALID_REQUEST', $message);
    }
}
