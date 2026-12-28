<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Status extends DTO
{
    public string $action;

    public string $description;

    #[Format('int32')]
    public int $groupId;

    public string $groupName;

    #[Format('int32')]
    public int $id;

    public string $name;
}
