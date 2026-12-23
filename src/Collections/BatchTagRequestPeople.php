<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BatchTagEntry;
use \TypedArray\TypedCollection;

final class BatchTagRequestPeople extends TypedCollection
{
    protected BatchTagEntry $type;
}
