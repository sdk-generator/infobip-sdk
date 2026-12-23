<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Phone2;
use \TypedArray\TypedCollection;

final class CreateRcsSenderApiRequestPhones extends TypedCollection
{
    protected Phone2 $type;
}
