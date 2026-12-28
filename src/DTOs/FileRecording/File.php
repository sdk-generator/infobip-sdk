<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\FileRecording;

use \InfobipSDK\Enums\FileFileFormat;
use \SDKRuntime\Models\DTO;

final class File extends DTO
{
    public FileFileFormat $fileFormat;

    public string $id;

    public string $name;
}
