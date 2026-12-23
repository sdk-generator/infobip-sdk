<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{CommonPushContact2AdditionalData, CommonPushContact2SystemData};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class CommonPushContact2 extends DTO
{
    #[ResponseOnly]
    public CommonPushContact2AdditionalData $additionalData;

    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public string $registrationId;

    #[ResponseOnly]
    public CommonPushContact2SystemData $systemData;
}
