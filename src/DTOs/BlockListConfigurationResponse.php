<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{BlockLevelResponse, BlockListConfigurationType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockListConfigurationResponse extends DTO
{
    #[Required]
    public BlockLevelResponse $level;

    #[Required]
    public BlockListConfigurationType $type;
}
