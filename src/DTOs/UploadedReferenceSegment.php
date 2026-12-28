<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class UploadedReferenceSegment extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $contentId;

    #[RequestOnly]
    public string $uploadedContentId;
}
