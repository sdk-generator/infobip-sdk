<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Url3;
use \TypedArray\TypedCollection;

final class InboundContactUrls extends TypedCollection
{
    protected Url3 $type;
}
