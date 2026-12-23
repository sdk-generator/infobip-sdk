<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{BlockActionType, BlocklistEventType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockListConfigurationRequest extends DTO
{
    #[Required]
    public BlockActionType $level;

    #[Required]
    public BlocklistEventType $type;
}
