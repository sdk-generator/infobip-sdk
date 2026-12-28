<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ViberBotMessageDestination;
use \TypedArray\TypedCollection;

final class ViberBotMessageDestinationArray extends TypedCollection
{
    protected ViberBotMessageDestination $type;
}
