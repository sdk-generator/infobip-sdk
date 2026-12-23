<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    MessagesApiMessageBodyType, MessagesApiMessageOrderStatusOrderStatus, MessagesApiMessageOrderStatusOrderType
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOrderStatusBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    public string $description;

    #[Length(min: 1)]
    public string $id;

    public MessagesApiMessageOrderStatusOrderStatus $orderStatus;

    public MessagesApiMessageOrderStatusOrderType $orderType;

    public string $title;
}
