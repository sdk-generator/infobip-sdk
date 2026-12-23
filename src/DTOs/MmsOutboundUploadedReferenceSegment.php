<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MmsOutboundSegmentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsOutboundUploadedReferenceSegment extends DTO
{
    #[Required]
    public MmsOutboundSegmentType $type;

    public string $contentId;

    #[Length(min: 1)]
    public string $uploadedContentId;
}
