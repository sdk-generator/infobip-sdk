<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EmailGroupDestination;
use \TypedArray\TypedCollection;

final class EmailGroupDestinationArray extends TypedCollection
{
    protected EmailGroupDestination $type;
}
