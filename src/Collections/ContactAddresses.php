<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Address;
use \TypedArray\TypedCollection;

final class ContactAddresses extends TypedCollection
{
    protected Address $type;
}
