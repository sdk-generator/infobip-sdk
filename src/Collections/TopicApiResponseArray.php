<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TopicApiResponse;
use \TypedArray\TypedCollection;

final class TopicApiResponseArray extends TypedCollection
{
    protected TopicApiResponse $type;
}
