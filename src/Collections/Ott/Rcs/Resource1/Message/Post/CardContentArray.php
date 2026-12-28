<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Ott\Rcs\Resource1\Message\Post;

use \InfobipSDK\DTOs\Ott\Rcs\Resource1\Message\Post\CardContent;
use \TypedArray\TypedCollection;

final class CardContentArray extends TypedCollection
{
    protected CardContent $type;
}
