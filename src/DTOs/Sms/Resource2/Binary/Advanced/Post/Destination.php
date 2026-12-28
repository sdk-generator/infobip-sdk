<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post;

use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Destination extends DTO
{
    #[RequestOnly]
    public string $messageId;

    #[RequestOnly, Required, Length(min: 0, max: 64)]
    public string $to;
}
