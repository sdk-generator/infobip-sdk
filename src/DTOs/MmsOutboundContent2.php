<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsOutboundContent2MessageSegments;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundContent2 extends DTO
{
    #[Required, Items(min: 1)]
    public MmsOutboundContent2MessageSegments $messageSegments;

    #[Length(min: 0, max: 66)]
    public string $title;
}
