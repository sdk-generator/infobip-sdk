<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\CreateRcsSenderApiRequest;

use \InfobipSDK\DTOs\CreateRcsSenderApiRequest\Phone;
use \TypedArray\TypedCollection;

final class PhoneArray extends TypedCollection
{
    protected Phone $type;
}
