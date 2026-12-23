<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CnamStorage extends DTO
{
    public bool $enabled;

    #[Required, Length(min: 0, max: 15)]
    public string $name;
}
