<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ViberTextMessage;
use \TypedArray\TypedCollection;

final class ViberTextMessageArray extends TypedCollection
{
    protected ViberTextMessage $type;
}
