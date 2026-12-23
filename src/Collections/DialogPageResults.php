<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DialogResponse;
use \TypedArray\TypedCollection;

final class DialogPageResults extends TypedCollection
{
    protected DialogResponse $type;
}
