<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsIsTypingEvent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public RcsIsTypingEventContent $event;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;
}
