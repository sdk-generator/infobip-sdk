<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{BlockLevelResponse, BlocklistEventType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockListConfigurationResponse extends DTO
{
    #[Required]
    public BlockLevelResponse $level;

    #[Required]
    public BlocklistEventType $type;
}
