<?php

// License: MIT (phrity/util-transformer, bundled by OpenReceive; see its LICENSE file).

namespace OpenReceive\Magento\Vendor\Phrity\Util\Transformer;

interface Type
{
    public const ARRAY = 'array';
    public const BOOLEAN = 'boolean';
    public const INTEGER = 'integer';
    public const NULL = 'NULL';
    public const NUMBER = 'double';
    public const OBJECT = 'object';
    public const STRING = 'string';
}
