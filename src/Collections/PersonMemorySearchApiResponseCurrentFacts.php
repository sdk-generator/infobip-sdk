<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InteractionFactApiResponse;
use \TypedArray\TypedCollection;

final class PersonMemorySearchApiResponseCurrentFacts extends TypedCollection
{
    protected InteractionFactApiResponse $type;
}
