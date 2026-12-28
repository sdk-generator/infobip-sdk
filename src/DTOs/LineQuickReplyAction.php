<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineQuickReplyAction\ActionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LineQuickReplyAction extends DTO
{
    #[Required]
    public ActionType $type;
}
