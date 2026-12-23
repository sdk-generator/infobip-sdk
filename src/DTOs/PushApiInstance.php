<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushApiInstanceAdditionalData;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class PushApiInstance extends DTO
{
    public PushApiInstanceAdditionalData $additionalData;

    #[ResponseOnly]
    public string $applicationId;

    public bool $isPrimary;

    #[ResponseOnly]
    public string $registrationId;

    public PushApiInstanceSystemData $systemData;
}
