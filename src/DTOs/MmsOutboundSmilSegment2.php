<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MmsOutboundSegmentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundSmilSegment2 extends DTO
{
    #[Required]
    public MmsOutboundSegmentType $type;

    #[Length(min: 0, max: 255)]
    public string $contentId;

    #[Length(min: 1)]
    public string $contentType;

    #[Length(min: 1)]
    public string $smil;
}
