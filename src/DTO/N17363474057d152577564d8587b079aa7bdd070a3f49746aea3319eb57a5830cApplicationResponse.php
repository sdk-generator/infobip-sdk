<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N17363474057d152577564d8587b079aa7bdd070a3f49746aea3319eb57a5830cApplicationResponse extends DTO
{
    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public N17363474057d152577564d8587b079aa7bdd070a3f49746aea3319eb57a5830cApplicationConfiguration $configuration;

    #[ResponseOnly]
    public bool $enabled;

    #[ResponseOnly]
    public string $name;
}
