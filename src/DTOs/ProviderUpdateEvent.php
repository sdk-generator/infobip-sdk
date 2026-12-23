<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProviderUpdateEvent extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public string $event;

    #[Required]
    public Provider $provider;
}
