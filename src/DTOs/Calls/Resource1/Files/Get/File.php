<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Files\Get;

use \InfobipSDK\Enums\FileFormat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class File extends DTO
{
    public string $creationTime;

    public int $duration;

    public string $expirationTime;

    #[Required]
    public FileFormat $fileFormat;

    public string $id;

    #[Required]
    public string $name;

    public int $size;
}
