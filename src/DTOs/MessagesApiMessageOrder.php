<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageOrderItemArray;
use \InfobipSDK\Enums\{
    MessagesApiMessageOrderCurrency, MessagesApiMessageOrderDetailsType, MessagesApiMessageOrderType
};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOrder extends DTO
{
    public string $catalogId;

    public MessagesApiMessageOrderCurrency $currency;

    public MessagesApiMessageOrderDetailsType $detailsType;

    public MessagesApiMessageOrderExpiration $expiration;

    public MessagesApiMessageOrderItemArray $items;

    public MessagesApiMessageOrderType $type;
}
