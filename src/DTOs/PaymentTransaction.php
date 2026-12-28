<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PaymentTransactionStatus, PaymentTransactionType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentTransaction extends DTO
{
    #[Required]
    public string $createdTimestamp;

    #[Required]
    public string $id;

    #[Required]
    public PaymentTransactionStatus $status;

    #[Required]
    public PaymentTransactionType $type;

    #[Required]
    public string $updatedTimestamp;
}
