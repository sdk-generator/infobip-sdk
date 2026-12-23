<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InteractionFactApiResponse;
use \TypedArray\TypedCollection;

final class PersonMemorySearchApiResponseCurrentFacts extends TypedCollection
{
    protected InteractionFactApiResponse $type;
}
