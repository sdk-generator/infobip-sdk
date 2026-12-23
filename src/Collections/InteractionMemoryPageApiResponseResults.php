<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InteractionMemoryApiResponse;
use \TypedArray\TypedCollection;

final class InteractionMemoryPageApiResponseResults extends TypedCollection
{
    protected InteractionMemoryApiResponse $type;
}
