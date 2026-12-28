<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StoredMoConfigurationArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class MoConfigurations extends DTO
{
    public StoredMoConfigurationArray $configurations;

    #[Format('int32')]
    public int $totalCount;
}
