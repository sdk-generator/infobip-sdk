<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\FilePage;

use \InfobipSDK\DTOs\FilePage\File;
use \TypedArray\TypedCollection;

final class FileArray extends TypedCollection
{
    protected File $type;
}
