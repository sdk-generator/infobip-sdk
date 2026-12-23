<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MoConfigurationsConfigurations;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class MoConfigurations extends DTO
{
    public MoConfigurationsConfigurations $configurations;

    #[Format('int32')]
    public int $totalCount;
}
