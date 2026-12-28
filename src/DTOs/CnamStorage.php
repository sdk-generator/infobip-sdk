<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CnamStorage extends DTO
{
    public bool $enabled;

    #[Required, Length(min: 0, max: 15)]
    public string $name;
}
