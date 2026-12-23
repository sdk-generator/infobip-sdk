<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ToDestination;
use \TypedArray\TypedCollection;

final class MessagesApiOutboundTypingStoppedEventDestinations extends TypedCollection
{
    protected ToDestination $type;
}
