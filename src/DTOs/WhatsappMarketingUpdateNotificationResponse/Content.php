<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WhatsappMarketingUpdateNotificationResponse;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Content extends DTO
{
    #[Length(min: 1)]
    public string $description;

    #[Length(min: 1)]
    public string $from;

    #[Length(min: 1)]
    public string $notificationMessagesStatus;

    #[Length(min: 1)]
    public string $sender;
}
