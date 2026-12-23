<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderUpdateEvent extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public string $event;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913Provider $provider;
}
