<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageOrderItems;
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

    public MessagesApiMessageOrderItems $items;

    public MessagesApiMessageOrderType $type;
}
