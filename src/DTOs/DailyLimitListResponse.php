<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DailyLimitArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DailyLimitListResponse extends DTO
{
    #[Required]
    public DailyLimitArray $limits;
}
