<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Sms\Resource2\Binary\Advanced\Post;

use \InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post\Destination;
use \TypedArray\TypedCollection;

final class DestinationArray extends TypedCollection
{
    protected Destination $type;
}
