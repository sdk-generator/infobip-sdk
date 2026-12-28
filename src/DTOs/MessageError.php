<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessageErrorGroup;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class MessageError extends DTO
{
    public string $description;

    #[Format('int32')]
    public int $groupId;

    public MessageErrorGroup $groupName;

    #[Format('int32')]
    public int $id;

    public string $name;

    public bool $permanent;
}
