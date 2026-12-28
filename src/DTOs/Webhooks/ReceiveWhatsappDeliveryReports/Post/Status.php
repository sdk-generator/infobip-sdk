<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveWhatsappDeliveryReports\Post;

use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class Status extends DTO
{
    #[RequestOnly]
    public string $action;

    #[RequestOnly]
    public string $description;

    #[RequestOnly, Format('int32')]
    public int $groupId;

    #[RequestOnly]
    public string $groupName;

    #[RequestOnly, Format('int32')]
    public int $id;

    #[RequestOnly]
    public string $name;
}
