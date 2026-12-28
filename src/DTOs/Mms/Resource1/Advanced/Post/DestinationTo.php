<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mms\Resource1\Advanced\Post;

use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class DestinationTo extends DTO
{
    #[RequestOnly]
    public string $messageId;

    #[RequestOnly, Required, Length(min: 0, max: 50)]
    public string $to;
}
