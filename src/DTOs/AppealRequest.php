<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppealRequest extends DTO
{
    #[Required, Length(min: 10, max: 2048)]
    public string $reason;
}
