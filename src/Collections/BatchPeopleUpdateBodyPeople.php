<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BatchPeopleUpdateBodyPeopleItem;
use \TypedArray\TypedCollection;

final class BatchPeopleUpdateBodyPeople extends TypedCollection
{
    protected BatchPeopleUpdateBodyPeopleItem $type;
}
