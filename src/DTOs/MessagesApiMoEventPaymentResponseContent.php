<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMoEventPaymentItemArray;
use \InfobipSDK\Enums\MessagesApiMoEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventPaymentResponseContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    public MessagesApiMoEventPaymentItemArray $items;

    public string $paymentId;

    public string $referenceId;

    #[Required]
    public string $status;

    #[Required]
    public MessagesApiMoEventPaymentTotal $total;

    public MessagesApiMoEventPaymentTransaction $transaction;
}
