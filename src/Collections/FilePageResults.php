<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\File2;
use \TypedArray\TypedCollection;

final class FilePageResults extends TypedCollection
{
    protected File2 $type;
}
