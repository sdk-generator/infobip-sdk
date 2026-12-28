<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageShippingArray;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOrderRequestBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    public string $imageUrl;

    public MessagesApiMessageOrder $order;

    #[Required]
    public MessagesApiMessagePayment $payment;

    public MessagesApiMessageShippingArray $shippings;

    public string $subtext;

    #[Required]
    public string $text;
}
