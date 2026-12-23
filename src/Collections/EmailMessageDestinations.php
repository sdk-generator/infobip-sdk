<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EmailGroupDestination;
use \TypedArray\TypedCollection;

final class EmailMessageDestinations extends TypedCollection
{
    protected EmailGroupDestination $type;
}
