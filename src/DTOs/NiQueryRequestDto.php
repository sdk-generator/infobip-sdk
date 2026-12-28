<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NiQueryRequestDto extends DTO
{
    #[Required]
    public AttributesRequestDto $attributes;

    #[Required]
    public string $callbackUrl;

    #[Required]
    public bool $consentGranted;

    #[Required]
    public string $phoneNumber;
}
