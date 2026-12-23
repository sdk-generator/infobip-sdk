<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSenderLaunchStatusEventCoverage;
use \InfobipSDK\Enums\RcsSenderStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsSenderLaunchStatusEvent extends DTO
{
    #[Required]
    public RcsSenderLaunchStatusEventCoverage $coverage;

    #[Required]
    public string $event;

    public PlatformParameters $platform;

    #[Required]
    public string $senderName;

    #[Required]
    public RcsSenderStatus $senderStatus;

    #[Required]
    public string $updatedAt;
}
