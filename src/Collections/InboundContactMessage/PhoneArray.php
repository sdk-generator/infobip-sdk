<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InboundContactMessage;

use \InfobipSDK\DTOs\InboundContactMessage\Phone;
use \TypedArray\TypedCollection;

final class PhoneArray extends TypedCollection
{
    protected Phone $type;
}
