<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InboundContact;

use \InfobipSDK\DTOs\InboundContact\Url;
use \TypedArray\TypedCollection;

final class UrlArray extends TypedCollection
{
    protected Url $type;
}
