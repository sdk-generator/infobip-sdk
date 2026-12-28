<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InboundContactMessage;

use \InfobipSDK\DTOs\InboundContactMessage\Url;
use \TypedArray\TypedCollection;

final class UrlArray extends TypedCollection
{
    protected Url $type;
}
