<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Entity;
use \TypedArray\TypedCollection;

final class EntityArray extends TypedCollection
{
    protected Entity $type;
}
