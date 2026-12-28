<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\FlowParticipant;

use \InfobipSDK\Collections\FlowParticipant\CommonPushContact\{AdditionalData, SystemData};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class CommonPushContact extends DTO
{
    #[ResponseOnly]
    public AdditionalData $additionalData;

    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public string $registrationId;

    #[ResponseOnly]
    public SystemData $systemData;
}
