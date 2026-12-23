<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConfigurationsResponseConfigurations;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConfigurationsResponse extends DTO
{
    #[Required]
    public ConfigurationsResponseConfigurations $configurations;
}
