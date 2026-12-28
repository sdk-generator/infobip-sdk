<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UrlContent;
use \TypedArray\TypedCollection;

final class UrlContentArray extends TypedCollection
{
    protected UrlContent $type;
}
