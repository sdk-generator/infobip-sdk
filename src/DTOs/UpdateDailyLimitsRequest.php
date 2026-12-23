<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateDailyLimitsRequestLimits;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class UpdateDailyLimitsRequest extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public UpdateDailyLimitsRequestLimits $limits;
}
