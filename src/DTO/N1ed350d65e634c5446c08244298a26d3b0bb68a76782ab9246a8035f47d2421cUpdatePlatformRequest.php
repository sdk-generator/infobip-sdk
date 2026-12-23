<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Sensitivity;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cUpdatePlatformRequest extends DTO
{
    #[Required, Length(min: 32, max: 32)]
    public string $configId;

    public bool $enabled;

    public Sensitivity $sensitivity;
}
