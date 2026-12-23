<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{WhatsappPaymentTransactionNotificationStatus, WhatsappPaymentTransactionNotificationType};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WhatsappPaymentTransactionNotification extends DTO
{
    public string $createdTimestamp;

    #[Length(min: 1)]
    public string $id;

    public WhatsappPaymentTransactionNotificationStatus $status;

    public WhatsappPaymentTransactionNotificationType $type;

    public string $updatedTimestamp;
}
