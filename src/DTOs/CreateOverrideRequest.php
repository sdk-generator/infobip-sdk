<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OverrideItemRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateOverrideRequest extends DTO
{
    #[Required, Length(min: 1, max: 10)]
    public OverrideItemRequestArray $overrides;
}
