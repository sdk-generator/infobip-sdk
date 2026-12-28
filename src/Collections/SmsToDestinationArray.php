<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SmsToDestination;
use \TypedArray\TypedCollection;

final class SmsToDestinationArray extends TypedCollection
{
    protected SmsToDestination $type;
}
