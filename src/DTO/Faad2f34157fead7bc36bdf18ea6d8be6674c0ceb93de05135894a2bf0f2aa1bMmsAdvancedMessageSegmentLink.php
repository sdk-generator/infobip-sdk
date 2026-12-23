<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsAdvancedMessageSegmentLink extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $contentId;

    #[RequestOnly]
    public string $contentType;

    #[RequestOnly, Required, Length(min: 1)]
    public string $contentUrl;
}
