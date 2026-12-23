<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\WhatsappMarketingUpdateNotificationResponse\Content;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WhatsappMarketingUpdateNotificationResponse extends DTO
{
    public Content $content;

    public string $createdAt;

    #[Length(min: 1)]
    public string $from;
}
