<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BatchTagEntry;
use \TypedArray\TypedCollection;

final class BatchTagRequestPeople extends TypedCollection
{
    protected BatchTagEntry $type;
}
