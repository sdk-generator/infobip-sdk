<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Destination4 extends DTO
{
    #[RequestOnly]
    public string $messageId;

    #[RequestOnly, Required, Length(min: 0, max: 64)]
    public string $to;
}
