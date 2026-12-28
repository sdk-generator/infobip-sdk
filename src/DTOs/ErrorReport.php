<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ErrorReport extends DTO
{
    #[Required]
    public string $description;

    #[Required, Format('int32')]
    public int $groupId;

    #[Required]
    public string $groupName;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public bool $permanent;
}
