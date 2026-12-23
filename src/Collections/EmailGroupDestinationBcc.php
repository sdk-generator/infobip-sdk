<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EmailToDestination;
use \TypedArray\TypedCollection;

final class EmailGroupDestinationBcc extends TypedCollection
{
    protected EmailToDestination $type;
}
