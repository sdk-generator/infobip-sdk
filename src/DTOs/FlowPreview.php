<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FlowPreview extends DTO
{
    #[Required]
    public string $expiresAt;

    #[Required, Length(min: 1)]
    public string $previewUrl;
}
