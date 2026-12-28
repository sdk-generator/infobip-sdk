<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PushUnificationResponse;

use \InfobipSDK\DTOs\PushUnificationResponse\MessageResponseMessageResponseDetails;
use \TypedArray\TypedCollection;

final class MessageResponseMessageResponseDetailsArray extends TypedCollection
{
    protected MessageResponseMessageResponseDetails $type;
}
