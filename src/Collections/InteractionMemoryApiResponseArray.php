<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InteractionMemoryApiResponse;
use \TypedArray\TypedCollection;

final class InteractionMemoryApiResponseArray extends TypedCollection
{
    protected InteractionMemoryApiResponse $type;
}
