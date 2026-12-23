<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EmailToDestination;
use \TypedArray\TypedCollection;

final class EmailGroupDestinationCc extends TypedCollection
{
    protected EmailToDestination $type;
}
