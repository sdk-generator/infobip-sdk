<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{RcsSenderStatus, RcsSenderStatusReason};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsSenderUpdateEvent extends DTO
{
    #[Required]
    public string $event;

    public string $googleAgentId;

    public PlatformParameters $platform;

    #[Required]
    public RcsSenderStatusReason $reason;

    #[Required]
    public string $senderName;

    #[Required]
    public RcsSenderStatus $senderStatus;

    #[Required]
    public string $updatedAt;
}
