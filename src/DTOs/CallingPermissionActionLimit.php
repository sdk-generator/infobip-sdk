<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CallingPermissionActionLimit extends DTO
{
    #[Required, Format('int32')]
    public int $currentUsage;

    public string $limitExpirationTime;

    #[Required, Format('int32')]
    public int $maxAllowed;

    #[Required]
    public string $timePeriod;
}
