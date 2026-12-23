<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ProviderSenderLaunchStatusFeedback;
use \InfobipSDK\Enums\ProviderLaunchStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProviderSenderLaunchStatus extends DTO
{
    public ProviderSenderLaunchStatusFeedback $feedback;

    #[Required]
    public string $name;

    public string $rejectionReason;

    #[Required]
    public ProviderLaunchStatus $status;

    #[Required]
    public string $updatedAt;
}
