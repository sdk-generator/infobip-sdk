<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventFieldResource;
use \TypedArray\TypedCollection;

final class EventDefinitionUpdateResourceFields extends TypedCollection
{
    protected EventFieldResource $type;
}
