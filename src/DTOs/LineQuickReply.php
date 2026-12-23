<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineQuickReplyItems;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class LineQuickReply extends DTO
{
    #[Required, Items(min: 0, max: 13)]
    public LineQuickReplyItems $items;
}
