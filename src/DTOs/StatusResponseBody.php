<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RequestStatus;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class StatusResponseBody extends DTO
{
    #[ResponseOnly]
    public string $message;

    #[ResponseOnly]
    public string $requestId;

    #[ResponseOnly]
    public RequestStatus $status;
}
