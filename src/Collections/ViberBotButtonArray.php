<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ViberBotButton;
use \TypedArray\TypedCollection;

final class ViberBotButtonArray extends TypedCollection
{
    protected ViberBotButton $type;
}
