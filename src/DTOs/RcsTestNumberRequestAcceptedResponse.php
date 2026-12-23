<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsTestDeviceStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTestNumberRequestAcceptedResponse extends DTO
{
    #[Required]
    public string $senderName;

    #[Required]
    public RcsTestDeviceStatus $status;

    #[Required]
    public string $testNumber;
}
