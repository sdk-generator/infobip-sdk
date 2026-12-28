<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FileResponse\FileFormat;
use \SDKRuntime\Models\DTO;

final class FileResponse extends DTO
{
    public string $creationTime;

    public FileFormat $fileFormat;

    public string $id;

    public string $name;

    public int $size;
}
