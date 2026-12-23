<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Entity;
use \TypedArray\TypedCollection;

final class PageEntityResults extends TypedCollection
{
    protected Entity $type;
}
