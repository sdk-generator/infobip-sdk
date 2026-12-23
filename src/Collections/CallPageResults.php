<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Call;
use \TypedArray\TypedCollection;

final class CallPageResults extends TypedCollection
{
    protected Call $type;
}
