<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class SMILSegment extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $contentId;

    #[RequestOnly, Required, Length(min: 1)]
    public string $contentType;

    #[RequestOnly]
    public string $smil;
}
