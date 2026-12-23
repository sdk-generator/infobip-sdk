<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\EventDefinitionCategory;
use \TypedArray\TypedCollection;

final class ListEventDefinitionsQueryCategory extends TypedCollection
{
    protected EventDefinitionCategory $type;
}
