<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Viber\Resource1\Message\File\Post;

use \InfobipSDK\DTOs\Viber\Resource1\Message\File\Post\SingleMessageInfo;
use \TypedArray\TypedCollection;

final class SingleMessageInfoArray extends TypedCollection
{
    protected SingleMessageInfo $type;
}
