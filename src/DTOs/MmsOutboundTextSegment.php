<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MmsOutboundSegmentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundTextSegment extends DTO
{
    #[Required]
    public MmsOutboundSegmentType $type;

    public string $contentId;

    #[Length(min: 0, max: 4096)]
    public string $text;
}
