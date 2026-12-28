<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\FilePage;

use \InfobipSDK\Enums\FileFileFormat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class File extends DTO
{
    public string $creationTime;

    public int $duration;

    public string $expirationTime;

    #[Required]
    public FileFileFormat $fileFormat;

    public string $id;

    #[Required]
    public string $name;

    public int $size;
}
