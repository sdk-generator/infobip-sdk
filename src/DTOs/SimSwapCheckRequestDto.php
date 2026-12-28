<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class SimSwapCheckRequestDto extends DTO
{
    #[Required]
    public bool $consentGranted;

    #[Required, Format('int32'), Range(min: 0)]
    public int $period;

    #[Required]
    public string $phoneNumber;
}
