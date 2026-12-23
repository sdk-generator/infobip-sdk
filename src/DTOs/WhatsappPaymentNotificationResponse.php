<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\WhatsappPaymentNotificationResponse\Content;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WhatsappPaymentNotificationResponse extends DTO
{
    public Content $content;

    public string $createdAt;

    #[Length(min: 1)]
    public string $from;
}
