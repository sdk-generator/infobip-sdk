<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsOutboundContentMessageSegments;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundContent extends DTO
{
    #[Required, Items(min: 1)]
    public MmsOutboundContentMessageSegments $messageSegments;

    #[Length(min: 0, max: 66)]
    public string $title;
}
