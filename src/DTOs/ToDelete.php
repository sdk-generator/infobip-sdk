<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ToDelete extends DTO
{
    #[Required, Length(min: 1, max: 255)]
    public string $to;
}
