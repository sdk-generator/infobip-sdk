<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Email\Resource3\Send\Post;

use \InfobipSDK\DTOs\Email\Resource3\Send\Post\ResponseDetails;
use \TypedArray\TypedCollection;

final class ResponseDetailsArray extends TypedCollection
{
    protected ResponseDetails $type;
}
