<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlockingConfigListResponseConfigs;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockingConfigListResponse extends DTO
{
    #[Required]
    public BlockingConfigListResponseConfigs $configs;
}
