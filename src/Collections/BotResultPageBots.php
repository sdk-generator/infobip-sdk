<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BotApiModel;
use \TypedArray\TypedCollection;

final class BotResultPageBots extends TypedCollection
{
    protected BotApiModel $type;
}
