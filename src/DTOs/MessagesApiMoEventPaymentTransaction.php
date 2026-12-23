<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMoEventPaymentTransactionType;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventPaymentTransaction extends DTO
{
    public string $id;

    public MessagesApiMoEventPaymentTransactionType $type;
}
