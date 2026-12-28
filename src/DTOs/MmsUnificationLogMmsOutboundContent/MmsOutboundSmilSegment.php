<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MmsUnificationLogMmsOutboundContent;

use \InfobipSDK\Enums\MmsOutboundSegmentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundSmilSegment extends DTO
{
    #[Required]
    public MmsOutboundSegmentType $type;

    #[Length(min: 0, max: 255)]
    public string $contentId;

    #[Required, Length(min: 1)]
    public string $contentType;

    #[Required, Length(min: 1)]
    public string $smil;
}
