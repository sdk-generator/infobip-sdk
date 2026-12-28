<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class NrsApiRequest extends DTO
{
    #[Required]
    public bool $consentGranted;

    #[Required, Pattern('^\\+?\\d{5,15}$'), Length(min: 5, max: 15)]
    public string $phoneNumber;
}
