<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlockingConfigArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockingConfigListResponse extends DTO
{
    #[Required]
    public BlockingConfigArray $configs;
}
