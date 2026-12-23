<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Phone;
use \TypedArray\TypedCollection;

final class ContactPhones extends TypedCollection
{
    protected Phone $type;
}
