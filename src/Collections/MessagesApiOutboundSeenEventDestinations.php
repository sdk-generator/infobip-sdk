<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ToDestination;
use \TypedArray\TypedCollection;

final class MessagesApiOutboundSeenEventDestinations extends TypedCollection
{
    protected ToDestination $type;
}
