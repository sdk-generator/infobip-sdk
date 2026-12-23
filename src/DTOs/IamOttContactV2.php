<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IamOttContactV2SystemData;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamOttContactV2 extends DTO
{
    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public IamOttContactV2SystemData $systemData;

    #[ResponseOnly]
    public string $userId;
}
