<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{CommonPushContactAdditionalData, CommonPushContactSystemData};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class CommonPushContact extends DTO
{
    #[ResponseOnly]
    public CommonPushContactAdditionalData $additionalData;

    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public string $registrationId;

    #[ResponseOnly]
    public CommonPushContactSystemData $systemData;
}
