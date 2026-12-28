<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineQuickReplyItemArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineQuickReply extends DTO
{
    #[Required, Length(min: 0, max: 13)]
    public LineQuickReplyItemArray $items;
}
