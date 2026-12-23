<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogError extends DTO
{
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

    #[ResponseOnly]
    public bool $permanent;
}
