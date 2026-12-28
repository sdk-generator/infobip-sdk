<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Viber\Message;

use \InfobipSDK\DTOs\Viber\Message\SingleMessageInfo;
use \TypedArray\TypedCollection;

final class SingleMessageInfoArray extends TypedCollection
{
    protected SingleMessageInfo $type;
}
