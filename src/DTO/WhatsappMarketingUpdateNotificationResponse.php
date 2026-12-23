<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WhatsappMarketingUpdateNotificationResponse extends DTO
{
    public WhatsappMarketingUpdateNotificationResponseContent $content;

    public string $createdAt;

    #[Length(min: 1)]
    public string $from;
}
