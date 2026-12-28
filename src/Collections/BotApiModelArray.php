<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BotApiModel;
use \TypedArray\TypedCollection;

final class BotApiModelArray extends TypedCollection
{
    protected BotApiModel $type;
}
