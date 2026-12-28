<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdatePlatformRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateBlockingConfigRequest extends DTO
{
    #[Required, Length(min: 1, max: 10)]
    public UpdatePlatformRequestArray $configs;
}
