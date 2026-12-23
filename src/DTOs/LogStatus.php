<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogStatus extends DTO
{
    #[ResponseOnly]
    public string $action;

    #[ResponseOnly]
    public string $description;

    #[ResponseOnly]
    public int $groupId;

    #[ResponseOnly]
    public string $groupName;

    #[ResponseOnly]
    public int $id;

    #[ResponseOnly]
    public string $name;
}
