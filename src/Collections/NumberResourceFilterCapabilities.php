<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\MessageType;
use \TypedArray\TypedCollection;

final class NumberResourceFilterCapabilities extends TypedCollection
{
    protected MessageType $type;
}
