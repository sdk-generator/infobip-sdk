<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PersonDestinationRequest;

use \InfobipSDK\DTOs\PersonDestinationRequest\CommonPushContact;
use \TypedArray\TypedCollection;

final class CommonPushContactArray extends TypedCollection
{
    protected CommonPushContact $type;
}
