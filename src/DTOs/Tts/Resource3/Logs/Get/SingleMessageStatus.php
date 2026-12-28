<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Logs\Get;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SingleMessageStatus extends DTO
{
    public string $description;

    #[Format('int32')]
    public int $groupId;

    public string $groupName;

    #[Format('int32')]
    public int $id;

    public string $name;
}
