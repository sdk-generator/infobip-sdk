<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BotApiModel;
use \TypedArray\TypedCollection;

final class BotResultPageBots extends TypedCollection
{
    protected BotApiModel $type;
}
