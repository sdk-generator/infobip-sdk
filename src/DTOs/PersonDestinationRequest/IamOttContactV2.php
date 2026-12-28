<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\PersonDestinationRequest;

use \InfobipSDK\Collections\PersonDestinationRequest\IamOttContactV2\SystemData;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamOttContactV2 extends DTO
{
    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public SystemData $systemData;

    #[ResponseOnly]
    public string $userId;
}
