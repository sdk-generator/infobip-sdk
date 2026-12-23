<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageOrderRequestBodyShippings;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOrderRequestBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    public string $imageUrl;

    public MessagesApiMessageOrder $order;

    public MessagesApiMessagePayment $payment;

    public MessagesApiMessageOrderRequestBodyShippings $shippings;

    public string $subtext;

    public string $text;
}
