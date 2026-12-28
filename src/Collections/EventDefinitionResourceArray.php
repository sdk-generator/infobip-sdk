<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventDefinitionResource;
use \TypedArray\TypedCollection;

final class EventDefinitionResourceArray extends TypedCollection
{
    protected EventDefinitionResource $type;
}
