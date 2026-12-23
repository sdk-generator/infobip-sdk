<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EventFieldResource;
use \TypedArray\TypedCollection;

final class EventDefinitionCreateResourceFields extends TypedCollection
{
    protected EventFieldResource $type;
}
