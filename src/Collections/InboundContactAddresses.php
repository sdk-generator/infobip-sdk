<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundAddress;
use \TypedArray\TypedCollection;

final class InboundContactAddresses extends TypedCollection
{
    protected InboundAddress $type;
}
