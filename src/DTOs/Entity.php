<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Entity extends DTO
{
    #[Required, Length(max: 255)]
    public string $entityId;

    #[Length(max: 255)]
    public string $entityName;
}
