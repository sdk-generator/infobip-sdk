<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AudioContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UrlAudioContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $fileUrl;

    #[Required]
    public AudioContentType $type;
}
