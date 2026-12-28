<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\NotificationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketingMessageClick extends DTO
{
    #[Required]
    public string $campaignId;

    #[Required]
    public string $clickedAt;

    #[Required]
    public string $from;

    #[Required]
    public string $messageId;

    #[Required]
    public NotificationType $notificationType;

    #[Required]
    public string $to;
}
