<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MmsUnificationLogMmsOutboundContent;

use \InfobipSDK\Collections\MmsUnificationLogMmsOutboundContent\MmsOutboundContent\MessageSegments;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundContent extends DTO
{
    #[Required, Length(min: 1)]
    public MessageSegments $messageSegments;

    #[Length(min: 0, max: 66)]
    public string $title;
}
