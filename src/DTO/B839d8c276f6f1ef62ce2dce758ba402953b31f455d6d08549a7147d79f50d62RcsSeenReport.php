<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsSeenReport extends DTO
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
