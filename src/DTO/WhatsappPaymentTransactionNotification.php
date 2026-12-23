<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{PaymentTransactionStatus, PaymentTransactionType};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WhatsappPaymentTransactionNotification extends DTO
{
    public string $createdTimestamp;

    #[Length(min: 1)]
    public string $id;

    public PaymentTransactionStatus $status;

    public PaymentTransactionType $type;

    public string $updatedTimestamp;
}
