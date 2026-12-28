<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Peopleevents\Resource2\Definitions\Get\Query;

use \InfobipSDK\Enums\EventDefinitionCategory;
use \TypedArray\TypedCollection;

final class Category extends TypedCollection
{
    protected EventDefinitionCategory $type;
}
