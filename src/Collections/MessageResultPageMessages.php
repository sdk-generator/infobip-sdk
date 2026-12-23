<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessageApiResponse;
use \TypedArray\TypedCollection;

final class MessageResultPageMessages extends TypedCollection
{
    protected MessageApiResponse $type;
}
