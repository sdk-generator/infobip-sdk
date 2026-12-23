<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RejectionReason extends DTO
{
    public string $description;

    public string $errorCode;

    public string $recommendedAction;
}
