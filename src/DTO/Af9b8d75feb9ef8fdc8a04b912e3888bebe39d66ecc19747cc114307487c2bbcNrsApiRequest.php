<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNrsApiRequest extends DTO
{
    #[Required]
    public bool $consentGranted;

    #[Required, Pattern('^\\+?\\d{5,15}$'), Length(min: 5, max: 15)]
    public string $phoneNumber;
}
