<?php

// License: MIT (openreceive/openreceive, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\OpenReceive;

/** A host wiring problem the engine can name (missing NWC_URI, unmigrated tables, mismatched hooks). */
final class ConfigurationError extends \RuntimeException
{
}
