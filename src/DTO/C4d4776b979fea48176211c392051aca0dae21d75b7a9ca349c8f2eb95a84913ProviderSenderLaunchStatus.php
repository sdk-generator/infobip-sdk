<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderSenderLaunchStatusFeedback;
use \InfobipSDK\Enums\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderLaunchStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderSenderLaunchStatus extends DTO
{
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderSenderLaunchStatusFeedback $feedback;

    #[Required]
    public string $name;

    public string $rejectionReason;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderLaunchStatus $status;

    #[Required]
    public string $updatedAt;
}
