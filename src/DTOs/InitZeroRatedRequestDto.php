<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InitZeroRatedRequestDto extends DTO
{
    #[Required]
    public bool $consentGranted;

    #[Required]
    public string $phoneNumber;

    public string $returnUrl;
}
