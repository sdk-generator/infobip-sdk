<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiChannelDestination;
use \TypedArray\TypedCollection;

final class ChannelsDestinationByChannel extends TypedCollection
{
    protected MessagesApiChannelDestination $type;
}
