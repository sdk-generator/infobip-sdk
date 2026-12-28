<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoveTreeNodeRequest\Position;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MoveTreeNodeRequest extends DTO
{
    #[Required]
    public Position $position;

    #[Required]
    public string $targetNodeId;
}
