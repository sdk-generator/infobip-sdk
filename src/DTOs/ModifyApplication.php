<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ModifyApplication extends DTO
{
    #[Length(max: 255)]
    public string $applicationName;
}
