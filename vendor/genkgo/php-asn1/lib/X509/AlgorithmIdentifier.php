<?php

// License: MIT (genkgo/php-asn1, bundled by OpenReceive; see its LICENSE file).
/*
 * This file is part of the PHPASN1 library.
 *
 * Copyright © Friedrich Große <friedrich.grosse@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace OpenReceive\Magento\Vendor\FG\X509;

use OpenReceive\Magento\Vendor\FG\ASN1\Universal\NullObject;
use OpenReceive\Magento\Vendor\FG\ASN1\Composite\AttributeTypeAndValue;

class AlgorithmIdentifier extends AttributeTypeAndValue
{
    public function __construct($objectIdentifierString)
    {
        parent::__construct($objectIdentifierString, new NullObject());
    }
}
