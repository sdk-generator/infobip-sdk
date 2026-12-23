<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateBlockingConfigRequestConfigs;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class UpdateBlockingConfigRequest extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public UpdateBlockingConfigRequestConfigs $configs;
}
