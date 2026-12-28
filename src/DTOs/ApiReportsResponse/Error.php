<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ApiReportsResponse;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Error extends DTO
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
