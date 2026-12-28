<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Ott\Rcs\Resource1\Message\Post;

use \InfobipSDK\DTOs\Ott\Rcs\Resource1\Message\Post\SingleMessageInfo;
use \TypedArray\TypedCollection;

final class SingleMessageInfoArray extends TypedCollection
{
    protected SingleMessageInfo $type;
}
