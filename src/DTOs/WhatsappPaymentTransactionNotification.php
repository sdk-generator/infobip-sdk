<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PaymentConfirmationContentStatus, WhatsappPaymentTransactionNotificationType};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WhatsappPaymentTransactionNotification extends DTO
{
    public string $createdTimestamp;

    #[Length(min: 1)]
    public string $id;

    public PaymentConfirmationContentStatus $status;

    public WhatsappPaymentTransactionNotificationType $type;

    public string $updatedTimestamp;
}
