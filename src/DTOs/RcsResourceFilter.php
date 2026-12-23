<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsResourceFilterResourceType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsResourceFilter extends DTO
{
    #[Required]
    public RcsResourceFilterResourceType $resourceType;

    #[Length(min: 1, max: 255)]
    public string $senderName;
}
