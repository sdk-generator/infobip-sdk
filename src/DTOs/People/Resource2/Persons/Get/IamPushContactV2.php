<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Get;

use \InfobipSDK\Collections\People\Resource2\Persons\Get\IamPushContactV2\{AdditionalData, SystemData};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamPushContactV2 extends DTO
{
    #[ResponseOnly]
    public AdditionalData $additionalData;

    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public bool $isPrimary;

    #[ResponseOnly]
    public string $registrationId;

    #[ResponseOnly]
    public SystemData $systemData;
}
