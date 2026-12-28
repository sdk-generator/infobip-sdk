<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Whatsapp\Resource1\Message\Audio\Post;

use \InfobipSDK\DTOs\Whatsapp\Resource1\Message\Audio\Post\SingleMessageInfo;
use \TypedArray\TypedCollection;

final class SingleMessageInfoArray extends TypedCollection
{
    protected SingleMessageInfo $type;
}
