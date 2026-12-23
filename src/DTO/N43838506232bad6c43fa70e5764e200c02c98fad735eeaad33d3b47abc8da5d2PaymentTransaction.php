<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionStatus,
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionType
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransaction extends DTO
{
    #[Required]
    public string $createdTimestamp;

    #[Required]
    public string $id;

    #[Required]
    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionStatus $status;

    #[Required]
    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionType $type;

    #[Required]
    public string $updatedTimestamp;
}
