<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Position;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MoveTreeNodeRequest extends DTO
{
    #[Required]
    public Position $position;

    #[Required]
    public string $targetNodeId;
}
