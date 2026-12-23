<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineQuickReplyItemType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineQuickReplyItem extends DTO
{
    #[Required]
    public LineQuickReplyAction $action;

    #[Length(min: 0, max: 1000)]
    public string $imageUrl;

    public LineQuickReplyItemType $type;
}
