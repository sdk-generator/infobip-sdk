<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{BlockLevelRequest, BlockListConfigurationType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockListConfigurationRequest extends DTO
{
    #[Required]
    public BlockLevelRequest $level;

    #[Required]
    public BlockListConfigurationType $type;
}
