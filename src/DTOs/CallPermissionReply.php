<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Response;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallPermissionReply extends DTO
{
    public string $expirationTimestamp;

    #[Required]
    public Response $response;
}
