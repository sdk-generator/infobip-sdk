<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FileResponse;
use \TypedArray\TypedCollection;

final class FilePageResponseResults extends TypedCollection
{
    protected FileResponse $type;
}
