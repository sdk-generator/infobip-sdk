<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PushStatusResponse extends DTO
{
    public string $description;

    #[Required]
    public int $groupId;

    #[Required]
    public string $groupName;

    #[Required]
    public int $id;

    #[Required]
    public string $name;
}
