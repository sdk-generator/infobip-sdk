<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Rcs\Resource2\Messages\Post;

use \InfobipSDK\Enums\MmsOutboundSegmentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundSmilSegment extends DTO
{
    #[Required]
    public MmsOutboundSegmentType $type;

    public string $contentId;

    #[Required, Length(min: 1)]
    public string $contentType;

    #[Required, Length(min: 1)]
    public string $smil;
}
