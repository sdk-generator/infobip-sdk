<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\FileRecording;

use \InfobipSDK\DTOs\FileRecording\File;
use \TypedArray\TypedCollection;

final class FileArray extends TypedCollection
{
    protected File $type;
}
