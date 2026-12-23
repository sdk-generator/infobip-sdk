<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FactPayload extends DTO
{
    #[Required]
    public string $key;

    public string $source;

    #[Required]
    public string $value;
}
