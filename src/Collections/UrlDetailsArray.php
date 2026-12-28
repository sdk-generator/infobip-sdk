<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UrlDetails;
use \TypedArray\TypedCollection;

final class UrlDetailsArray extends TypedCollection
{
    protected UrlDetails $type;
}
