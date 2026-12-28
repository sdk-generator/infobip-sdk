<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundAddress;
use \TypedArray\TypedCollection;

final class InboundAddressArray extends TypedCollection
{
    protected InboundAddress $type;
}
