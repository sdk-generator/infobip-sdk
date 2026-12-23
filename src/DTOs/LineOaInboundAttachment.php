<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundAttachment extends DTO
{
    #[Required, Length(min: 1)]
    public string $downloadId;

    #[Required, Length(min: 1)]
    public string $fileName;
}
