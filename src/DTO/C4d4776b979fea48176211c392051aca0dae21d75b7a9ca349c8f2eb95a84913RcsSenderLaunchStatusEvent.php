<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderLaunchStatusEventCoverage;
use \InfobipSDK\Enums\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderLaunchStatusEvent extends DTO
{
    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderLaunchStatusEventCoverage $coverage;

    #[Required]
    public string $event;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913PlatformParameters $platform;

    #[Required]
    public string $senderName;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderStatus $senderStatus;

    #[Required]
    public string $updatedAt;
}
