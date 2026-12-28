<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\N2fa\Resource2\Applications\ByAppId\Messages\Get;

use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Get\Message;
use \TypedArray\TypedCollection;

final class MessageArray extends TypedCollection
{
    protected Message $type;
}
