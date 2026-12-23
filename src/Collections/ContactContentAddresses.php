<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AddressContent;
use \TypedArray\TypedCollection;

final class ContactContentAddresses extends TypedCollection
{
    protected AddressContent $type;
}
