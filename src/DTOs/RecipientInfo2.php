<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RecipientInfo2 extends DTO
{
    public string $deviceName;

    public string $deviceType;

    public string $ipAddress;

    public string $os;

    public string $userAgent;
}
