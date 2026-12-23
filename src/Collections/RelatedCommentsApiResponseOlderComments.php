<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RelatedMessageApiResponse;
use \TypedArray\TypedCollection;

final class RelatedCommentsApiResponseOlderComments extends TypedCollection
{
    protected RelatedMessageApiResponse $type;
}
