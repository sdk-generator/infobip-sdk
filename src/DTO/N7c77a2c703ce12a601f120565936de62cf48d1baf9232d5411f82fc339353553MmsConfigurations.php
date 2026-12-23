<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsConfigurationsConfigurations;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsConfigurations extends DTO
{
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsConfigurationsConfigurations $configurations;

    #[Format('int32')]
    public int $totalCount;
}
