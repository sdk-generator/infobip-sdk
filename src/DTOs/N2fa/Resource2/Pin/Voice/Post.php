<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\Voice;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[RequestOnly, Required]
    public string $applicationId;

    public string $from;

    #[RequestOnly, Required]
    public string $messageId;

    #[RequestOnly]
    public StringMap $placeholders;

    #[RequestOnly, Required]
    public string $to;

    #[RequestOnly]
    public bool $trackDelivery;
}
