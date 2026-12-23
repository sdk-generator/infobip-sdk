<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateDailyLimitsRequestLimits;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CreateDailyLimitsRequest extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public CreateDailyLimitsRequestLimits $limits;
}
