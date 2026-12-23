<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AttachNumberPoolRequest extends DTO
{
    #[Length(min: 1, max: 100)]
    public string $numberPoolId;

    #[Length(min: 1, max: 1000)]
    public string $reason;
}
