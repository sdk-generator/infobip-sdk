<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsBrand extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $brandName;
}
