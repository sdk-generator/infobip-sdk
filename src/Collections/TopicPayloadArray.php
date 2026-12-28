<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TopicPayload;
use \TypedArray\TypedCollection;

final class TopicPayloadArray extends TypedCollection
{
    protected TopicPayload $type;
}
