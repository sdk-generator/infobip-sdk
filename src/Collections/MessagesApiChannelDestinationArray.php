<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiChannelDestination;
use \TypedArray\TypedCollection;

final class MessagesApiChannelDestinationArray extends TypedCollection
{
    protected MessagesApiChannelDestination $type;
}
