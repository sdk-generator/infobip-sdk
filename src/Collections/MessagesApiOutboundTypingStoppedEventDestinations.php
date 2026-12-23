<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ToDestination;
use \TypedArray\TypedCollection;

final class MessagesApiOutboundTypingStoppedEventDestinations extends TypedCollection
{
    protected ToDestination $type;
}
