<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class CamaraSimSwapCheckRequestDto extends DTO
{
    #[Format('int32'), Range(min: 1, max: 2400)]
    public int $maxAge;

    #[Required]
    public string $phoneNumber;
}
