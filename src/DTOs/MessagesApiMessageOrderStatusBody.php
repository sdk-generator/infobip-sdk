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

    #[Required, Length(min: 1)]
    public string $id;

    #[Required]
    public MessagesApiMessageOrderStatusOrderStatus $orderStatus;

    #[Required]
    public MessagesApiMessageOrderStatusOrderType $orderType;

    public string $title;
}
