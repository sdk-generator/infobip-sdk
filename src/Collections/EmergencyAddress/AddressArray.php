<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\EmergencyAddress;

use \InfobipSDK\DTOs\EmergencyAddress\Address;
use \TypedArray\TypedCollection;

final class AddressArray extends TypedCollection
{
    protected Address $type;
}
