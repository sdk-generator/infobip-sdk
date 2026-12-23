<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ViberBotMessage;
use \TypedArray\TypedCollection;

final class ViberBotRequestMessages extends TypedCollection
{
    protected ViberBotMessage $type;
}
