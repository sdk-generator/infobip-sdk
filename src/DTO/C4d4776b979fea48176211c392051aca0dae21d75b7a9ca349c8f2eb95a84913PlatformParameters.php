<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913PlatformParameters extends DTO
{
    #[Length(min: 1, max: 255)]
    public string $applicationId;

    #[Length(min: 1, max: 255)]
    public string $entityId;
}
