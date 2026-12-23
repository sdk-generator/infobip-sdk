<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ScoredInteractionMemoryApiResponse;
use \TypedArray\TypedCollection;

final class PersonMemorySearchApiResponseResults extends TypedCollection
{
    protected ScoredInteractionMemoryApiResponse $type;
}
