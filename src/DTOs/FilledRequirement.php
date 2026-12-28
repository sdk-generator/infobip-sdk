<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FilledRequirement extends DTO
{
    #[Required]
    public string $key;

    #[Required]
    public stdClass $value;
}
