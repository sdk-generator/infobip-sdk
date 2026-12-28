<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WhatsAppData;

use \InfobipSDK\DTOs\WhatsAppData\Address;
use \TypedArray\TypedCollection;

final class AddressArray extends TypedCollection
{
    protected Address $type;
}
