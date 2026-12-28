<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundPhone;
use \TypedArray\TypedCollection;

final class InboundPhoneArray extends TypedCollection
{
    protected InboundPhone $type;
}
