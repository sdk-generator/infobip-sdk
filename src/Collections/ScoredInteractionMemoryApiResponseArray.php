<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ScoredInteractionMemoryApiResponse;
use \TypedArray\TypedCollection;

final class ScoredInteractionMemoryApiResponseArray extends TypedCollection
{
    protected ScoredInteractionMemoryApiResponse $type;
}
