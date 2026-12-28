<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InboundContactMessage;

use \InfobipSDK\DTOs\InboundContactMessage\Address;
use \TypedArray\TypedCollection;

final class AddressArray extends TypedCollection
{
    protected Address $type;
}
