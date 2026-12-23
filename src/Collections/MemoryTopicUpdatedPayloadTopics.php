<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TopicPayload;
use \TypedArray\TypedCollection;

final class MemoryTopicUpdatedPayloadTopics extends TypedCollection
{
    protected TopicPayload $type;
}
