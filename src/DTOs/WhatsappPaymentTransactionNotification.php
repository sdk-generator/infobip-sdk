<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Status6, Type6};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WhatsappPaymentTransactionNotification extends DTO
{
    public string $createdTimestamp;

    #[Length(min: 1)]
    public string $id;

    public Status6 $status;

    public Type6 $type;

    public string $updatedTimestamp;
}
