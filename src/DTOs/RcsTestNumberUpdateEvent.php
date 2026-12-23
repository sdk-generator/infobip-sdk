<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{RcsSenderStatus, RcsTestDeviceStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTestNumberUpdateEvent extends DTO
{
    public string $completedAt;

    #[Required]
    public string $event;

    public PlatformParameters $platform;

    #[Required]
    public string $senderName;

    #[Required]
    public RcsSenderStatus $senderStatus;

    #[Required]
    public string $testNumber;

    #[Required]
    public RcsTestDeviceStatus $testNumberStatus;

    #[Required]
    public string $updatedAt;
}
