<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class DestinationAsTo extends DTO
{
    #[RequestOnly]
    public string $messageId;

    #[RequestOnly, Required, Length(min: 0, max: 50)]
    public string $to;
}
