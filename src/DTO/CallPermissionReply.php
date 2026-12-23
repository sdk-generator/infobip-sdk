<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallResponseType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallPermissionReply extends DTO
{
    public string $expirationTimestamp;

    #[Required]
    public CallResponseType $response;
}
