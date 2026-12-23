<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventDefinitionResource;
use \TypedArray\TypedCollection;

final class ListEventDefinitionsResponse200 extends TypedCollection
{
    protected EventDefinitionResource $type;
}
