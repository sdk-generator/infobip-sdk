<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessageApiResponse;
use \TypedArray\TypedCollection;

final class MessageResultPageMessages extends TypedCollection
{
    protected MessageApiResponse $type;
}
