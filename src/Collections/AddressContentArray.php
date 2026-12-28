<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AddressContent;
use \TypedArray\TypedCollection;

final class AddressContentArray extends TypedCollection
{
    protected AddressContent $type;
}
