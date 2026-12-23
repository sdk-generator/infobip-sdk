<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundAddress;
use \TypedArray\TypedCollection;

final class InboundContactAddresses extends TypedCollection
{
    protected InboundAddress $type;
}
