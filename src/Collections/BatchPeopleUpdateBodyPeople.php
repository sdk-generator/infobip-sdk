<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\People\Resource2\Persons\Batch\Patch\People\Item;
use \TypedArray\TypedCollection;

final class BatchPeopleUpdateBodyPeople extends TypedCollection
{
    protected Item $type;
}
