<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ListItemFieldResource;
use \TypedArray\TypedCollection;

final class ListItemResourceFields extends TypedCollection
{
    protected ListItemFieldResource $type;
}
