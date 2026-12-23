<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FileResponse;
use \TypedArray\TypedCollection;

final class FilePageResponseResults extends TypedCollection
{
    protected FileResponse $type;
}
