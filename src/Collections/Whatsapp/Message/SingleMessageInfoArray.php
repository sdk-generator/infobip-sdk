<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Whatsapp\Message;

use \InfobipSDK\DTOs\Whatsapp\Message\SingleMessageInfo;
use \TypedArray\TypedCollection;

final class SingleMessageInfoArray extends TypedCollection
{
    protected SingleMessageInfo $type;
}
