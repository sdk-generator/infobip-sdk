<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMoEventPaymentResponseContentItems;
use \InfobipSDK\Enums\MessagesApiMoEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventPaymentResponseContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    public MessagesApiMoEventPaymentResponseContentItems $items;

    public string $paymentId;

    public string $referenceId;

    public string $status;

    public MessagesApiMoEventPaymentTotal $total;

    public MessagesApiMoEventPaymentTransaction $transaction;
}
