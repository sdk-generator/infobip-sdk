<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\HmacAlgorithm;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class HmacCredentials extends DTO
{
    #[Required]
    public HmacAlgorithm $algorithm;

    #[Required, Length(min: 1, max: 255)]
    public string $secretKey;
}
