<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ClientRequestStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RequestInfo extends DTO
{
    public string $failureMessage;

    #[Required]
    public string $requestId;

    #[Required]
    public ClientRequestStatus $status;
}
