<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{BlockActionType, MoActionType};
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class BlockAction extends DTO
{
    #[ResponseOnly]
    public bool $editable;

    #[Required]
    public MoActionType $type;

    public BlockActionType $blockType;
}
