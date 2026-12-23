<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Entity;
use \TypedArray\TypedCollection;

final class PageEntityResults extends TypedCollection
{
    protected Entity $type;
}
