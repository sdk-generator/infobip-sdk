<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Phone2;
use \TypedArray\TypedCollection;

final class EditRcsSenderApiRequestPhones extends TypedCollection
{
    protected Phone2 $type;
}
