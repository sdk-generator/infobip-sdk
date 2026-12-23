<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ViberBotMessage;
use \TypedArray\TypedCollection;

final class ViberBotRequestMessages extends TypedCollection
{
    protected ViberBotMessage $type;
}
