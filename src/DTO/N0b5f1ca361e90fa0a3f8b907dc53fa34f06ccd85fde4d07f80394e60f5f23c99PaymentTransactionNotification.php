<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionStatus,
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionType
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99PaymentTransactionNotification extends DTO
{
    public string $createdTimestamp;

    #[Length(min: 1)]
    public string $id;

    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionStatus $status;

    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionType $type;

    public string $updatedTimestamp;
}
