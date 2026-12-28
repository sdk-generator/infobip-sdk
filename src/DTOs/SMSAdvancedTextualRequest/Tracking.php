<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SMSAdvancedTextualRequest;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Tracking extends DTO
{
    #[RequestOnly]
    public string $baseUrl;

    #[RequestOnly]
    public string $processKey;

    #[RequestOnly]
    public string $track;

    #[RequestOnly]
    public string $type;
}
