<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsSeenReport extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $entityId;

    #[Required]
    public string $from;

    #[Required]
    public string $messageId;

    #[Required]
    public string $seenAt;

    #[Required]
    public string $sentAt;

    #[Required]
    public string $to;
}
