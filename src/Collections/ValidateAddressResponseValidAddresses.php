<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Address3;
use \TypedArray\TypedCollection;

final class ValidateAddressResponseValidAddresses extends TypedCollection
{
    protected Address3 $type;
}
