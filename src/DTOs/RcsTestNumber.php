<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsTestDeviceStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTestNumber extends DTO
{
    #[Required]
    public bool $primary;

    #[Required]
    public RcsTestDeviceStatus $status;

    #[Required]
    public string $testNumber;

    #[Required]
    public string $updatedAt;
}
