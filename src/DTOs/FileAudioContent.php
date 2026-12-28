<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AudioContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FileAudioContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $fileId;

    #[Required]
    public AudioContentType $type;
}
