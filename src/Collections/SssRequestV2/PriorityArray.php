<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SssRequestV2;

use \InfobipSDK\DTOs\SssRequestV2\Priority;
use \TypedArray\TypedCollection;

final class PriorityArray extends TypedCollection
{
    protected Priority $type;
}
