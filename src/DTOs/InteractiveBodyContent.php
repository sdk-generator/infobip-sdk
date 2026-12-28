<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveBodyContent extends DTO
{
    #[Required, Length(min: 1, max: 1024)]
    public string $text;
}
