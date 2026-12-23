<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{IamPushContactV2AdditionalData, IamPushContactV2SystemData};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamPushContactV2 extends DTO
{
    #[ResponseOnly]
    public IamPushContactV2AdditionalData $additionalData;

    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public bool $isPrimary;

    #[ResponseOnly]
    public string $registrationId;

    #[ResponseOnly]
    public IamPushContactV2SystemData $systemData;
}
