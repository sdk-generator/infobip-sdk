<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Attachment3 extends DTO
{
    #[Required, Length(min: 1)]
    public string $downloadId;

    #[Required, Length(min: 1)]
    public string $fileName;

    #[Required, Length(min: 1)]
    public string $url;
}
