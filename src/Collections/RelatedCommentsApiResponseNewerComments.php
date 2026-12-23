<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RelatedMessageApiResponse;
use \TypedArray\TypedCollection;

final class RelatedCommentsApiResponseNewerComments extends TypedCollection
{
    protected RelatedMessageApiResponse $type;
}
