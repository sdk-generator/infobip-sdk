<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveEmailDeliveryReports\Post;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ErrorInfo extends DTO
{
    public string $description;

    #[Format('int32')]
    public int $groupId;

    public string $groupName;

    #[Format('int32')]
    public int $id;

    public string $name;

    public bool $permanent;
}
