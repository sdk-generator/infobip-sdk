<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mms\Resource1\Advanced\Post;

use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class MmsAdvancedMessageSegmentText extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $contentId;

    #[RequestOnly]
    public string $text;
}
