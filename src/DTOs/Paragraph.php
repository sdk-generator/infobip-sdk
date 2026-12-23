<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Paragraph extends DTO
{
    #[Required, Length(min: 9, max: 400)]
    public string $value;
}
