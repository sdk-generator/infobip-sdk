<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Rcs\Resource2\Messages\Post;

use \InfobipSDK\Enums\MmsOutboundSegmentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundTextSegment extends DTO
{
    #[Required]
    public MmsOutboundSegmentType $type;

    public string $contentId;

    #[Required, Length(min: 0, max: 4096)]
    public string $text;
}
